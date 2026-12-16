<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CryptoAccount;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Settings;
use App\Models\Plans;
use App\Models\User_plans;
use App\Models\Mt4Details;
use App\Models\Deposit;
use App\Models\SettingsCont;
use App\Models\Wdmethod;
use App\Models\Withdrawal;
use App\Models\Tp_Transaction;
use App\Models\Notification;
use App\Models\Signal;
use App\Models\UserSignal;
use App\Models\UserPlanRequirement;
use App\Models\PlanPurchase;
use App\Traits\PingServer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ViewsController extends Controller
{
    use PingServer;

    public function dashboard(Request $request)
    {

        $settings = Settings::where('id', '1')->first();
        $user = User::find(auth()->user()->id);

        //check if user does not have ref link then update his link
        if ($user->ref_link == '') {
            User::where('id', $user->id)
                ->update([
                    'ref_link' => $settings->site_address . '/ref/' . $user->username,
                ]);
        }

        //give reg bonus if new
        if ($user->signup_bonus != "received" && ($settings->signup_bonus != NULL && $settings->signup_bonus > 0)) {
            User::where('id', $user->id)
                ->update([
                    'bonus' => $user->bonus + $settings->signup_bonus,
                    'account_bal' => $user->account_bal + $settings->signup_bonus,
                    'signup_bonus' => "received",
                ]);
            //create history
            Tp_Transaction::create([
                'user' => Auth::user()->id,
                'plan' => "SignUp Bonus",
                'amount' => $settings->signup_bonus,
                'type' => "Bonus",
            ]);
        }

        if (DB::table('crypto_accounts')->where('user_id', Auth::user()->id)->doesntExist()) {
            $cryptoaccnt = new CryptoAccount();
            $cryptoaccnt->user_id = Auth::user()->id;
            $cryptoaccnt->save();
        }

        //sum total deposited
        $total_deposited = DB::table('deposits')->where('user', $user->id)->where('status', 'Processed')->sum('amount');

        $total_withdrawal = DB::table('withdrawals')->where('user', $user->id)->where('status', 'Processed')->sum('amount');

        $required_signal = UserSignal::where('user_id', $user->id)->where('status', 'on')->where('purchased', false)->where(function ($q) {
            $q->where('purchase_status', '!=', 'pending')->orWhereNull('purchase_status');
        })->with('signal')->first();
        $pending_signal = UserSignal::where('user_id', $user->id)->where('status', 'on')->where('purchased', false)->where('purchase_status', 'pending')->with('signal')->first();
        $required_plan = UserPlanRequirement::where('user_id', $user->id)->where('status', 'on')->with('plan')->first();

        //log user out if not blocked by admin
        if ($user->status != "active") {
            $request->session()->flush();
            return redirect()->route('dashboard');
        }

        return view('user.dashboard', [
            'title' => 'Account Dashboard',
            'deposited' => $total_deposited,
            'total_withdrawal' => $total_withdrawal,
            'trading_accounts' => Mt4Details::where('client_id', Auth::user()->id)->count(),
            'plans' => User_plans::where('user', Auth::user()->id)->where('active', 'yes')->orderByDesc('id')->skip(0)->take(2)->get(),
            't_history' => Tp_Transaction::where('user', Auth::user()->id)
                ->where('type', '<>', 'ROI')
                ->orderByDesc('id')->skip(0)->take(10)
                ->get(),
            'required_signal' => $required_signal,
            'pending_signal' => $pending_signal,
            'required_plan' => $required_plan,
        ]);
    }

    //Purchase signal page (list active signals)
    public function userSignals()
    {
        return view('user.signals.purchase', [
            'title' => 'Purchase Signal',
            'signals' => Signal::where('status', 'active')->orderByDesc('id')->get(),
        ]);
    }

    //Select payment method page for a signal
    public function purchaseSignal($id)
    {
        $signal = Signal::where('id', $id)->first();
        if (!$signal) {
            abort(404);
        }

        $cryptoOnly = $this->signalCryptoOnly();

        $methods = Wdmethod::where(function ($query) {
            $query->where('type', '=', 'deposit')
                ->orWhere('type', '=', 'both');
        })->where('status', 'enabled')
            ->when($cryptoOnly, function ($query) {
                // Fresh crypto deposit only: no bank transfer or other currency methods.
                $query->where('methodtype', 'crypto');
            })
            ->orderByDesc('id')->get();

        return view('user.signals.payment', [
            'title' => 'Purchase ' . $signal->name,
            'signal' => $signal,
            'methods' => $methods,
            'cryptoOnly' => $cryptoOnly,
        ]);
    }

    /**
     * Signal purchases are paid by a fresh deposit to an enabled crypto
     * wallet when the admin setting is on. Defaults to on for older databases
     * that do not have the signal_crypto_only column yet.
     */
    private function signalCryptoOnly(): bool
    {
        $settings = Settings::where('id', '1')->first();

        return ($settings->signal_crypto_only ?? 'on') !== 'off';
    }

    //Submit signal purchase payment proof (goes to pending until admin confirms)
    public function submitSignalPurchase(Request $request)
    {
        $request->validate([
            'signal_id' => 'required|exists:signals,id',
            'method_id' => 'required|exists:wdmethods,id',
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $method = Wdmethod::where('id', $request->method_id)
            ->where('status', 'enabled')
            ->where(function ($query) {
                $query->where('type', 'deposit')->orWhere('type', 'both');
            })
            ->when($this->signalCryptoOnly(), function ($query) {
                $query->where('methodtype', 'crypto');
            })
            ->first();

        if (!$method) {
            return redirect()->back()->with('error', 'Choose an available crypto wallet to pay with.');
        }

        $path = $request->file('proof')->store('uploads', 'public');

        $userSignal = UserSignal::firstOrNew([
            'user_id' => Auth::user()->id,
            'signal_id' => $request->signal_id,
        ]);
        $userSignal->status = 'on';
        $userSignal->purchased = false;
        $userSignal->payment_method = $method->name;
        $userSignal->proof = $path;
        $userSignal->purchase_status = 'pending';
        $userSignal->save();

        return redirect()->route('user.subscriptions')
            ->with('success', 'Your payment proof has been submitted successfully! Once the admin confirms your transaction, your signal will be activated.');
    }

    //Pay for a signal instantly using wallet balance
    public function purchaseSignalWithWallet(Request $request)
    {
        if ($this->signalCryptoOnly()) {
            return redirect()->back()->with('error', 'Signal purchases are paid by a fresh crypto deposit. Wallet balance cannot be used for signals.');
        }

        $request->validate([
            'signal_id' => 'required|exists:signals,id',
        ]);

        $user = User::where('id', Auth::user()->id)->first();
        $signal = Signal::where('id', $request->signal_id)->first();
        $price = $signal->price;

        if ($user->account_bal < $price) {
            return redirect()->back()->with('error', 'Insufficient wallet balance to purchase this signal.');
        }

        User::where('id', $user->id)->update([
            'account_bal' => $user->account_bal - $price,
        ]);

        $userSignal = UserSignal::firstOrNew([
            'user_id' => $user->id,
            'signal_id' => $signal->id,
        ]);
        $userSignal->status = 'on';
        $userSignal->purchased = true;
        $userSignal->payment_method = 'Wallet Balance';
        $userSignal->purchase_status = 'paid';
        $userSignal->proof = null;
        $userSignal->save();

        return redirect()->route('user.subscriptions')
            ->with('success', 'Signal purchased successfully using your wallet balance!');
    }

    //Plan payment method page (crypto / bank gateway)
    public function planPayment(Request $request)
    {
        $data = $request->session()->get('plan_payment');
        if (!$data || !isset($data['plan_id'])) {
            return redirect()->route('mplans')->with('error', 'Please select an investment plan first.');
        }

        $plan = Plans::where('id', $data['plan_id'])->first();
        $method = Wdmethod::where('id', $data['method_id'])->first();
        if (!$plan || !$method) {
            return redirect()->route('mplans')->with('error', 'Invalid plan or payment method.');
        }

        return view('user.plans.payment', [
            'title' => 'Purchase ' . $plan->name,
            'plan' => $plan,
            'method' => $method,
            'amount' => $data['amount'],
        ]);
    }

    //Submit plan purchase payment proof (goes to pending until admin confirms)
    public function submitPlanPurchase(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'method_id' => 'required|exists:wdmethods,id',
            'amount' => 'required|numeric|min:0.01',
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $method = Wdmethod::where('id', $request->method_id)->first();
        $path = $request->file('proof')->store('uploads', 'public');

        PlanPurchase::create([
            'user_id' => Auth::user()->id,
            'plan_id' => $request->plan_id,
            'amount' => $request->amount,
            'payment_method' => $method->name,
            'proof' => $path,
            'purchase_status' => 'pending',
            'purchased' => false,
        ]);

        return redirect()->route('myplans', ['sort' => 'All'])
            ->with('success', 'Your payment proof has been submitted successfully! Once the admin confirms your transaction, your plan will be activated.');
    }

    //Active subscriptions page
    public function activeSubscriptions()
    {
        return view('user.signals.subscriptions', [
            'title' => 'Active Subscriptions',
            'subscriptions' => UserSignal::where('user_id', Auth::user()->id)
                ->where(function ($q) {
                    $q->where('purchased', true)->orWhere('purchase_status', 'pending');
                })
                ->with('signal')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    //Profile route
    public function profile()
    {
        $userinfo = User::where('id', Auth::user()->id)->first();
        return view('user.profile')->with(array(
            'userinfo' => $userinfo,
            'title' => 'Profile',
        ));
    }

    //return add withdrawal account form view
    public function accountdetails()
    {
        return view('user.updateacct')->with(array(
            'title' => 'Update account details',
        ));
    }


    //support route
    public function support()
    {
        return view('user.support')
            ->with(array(
                'title' => 'Support',
            ));
    }

    //Trading history route
    public function tradinghistory()
    {
        return view('user.thistory')
            ->with(array(
                't_history' => Tp_Transaction::where('user', Auth::user()->id)
                    ->where('type', 'ROI')
                    ->orderByDesc('id')
                    ->paginate(15),
                'title' => 'Trading History',
            ));
    }

    //Account transactions history route
    public function accounthistory()
    {
        return view('user.transactions')
            ->with(array(
                't_history' => Tp_Transaction::where('user', Auth::user()->id)
                    ->where('type', '<>', 'ROI')
                    ->orderByDesc('id')
                    ->get(),

                'withdrawals' => Withdrawal::where('user', Auth::user()->id)->orderBy('id', 'desc')
                    ->get(),
                'deposits' => Deposit::where('user', Auth::user()->id)->orderBy('id', 'desc')
                    ->get(),
                'title' => 'Account Transactions History',

            ));
    }

    //Return deposit route
    public function deposits()
    {
        $paymethod = Wdmethod::where(function ($query) {
            $query->where('type', '=', 'deposit')
                ->orWhere('type', '=', 'both');
        })->where('status', 'enabled')->orderByDesc('id')->get();

        //sum total deposited
        $total_deposited = DB::table('deposits')->where('user', auth()->user()->id)->where('status', 'Processed')->sum('amount');

        return view('user.deposits')
            ->with(array(
                'title' => 'Fund your account',
                'dmethods' => $paymethod,
                'deposits' => Deposit::where(['user' => Auth::user()->id])
                    ->orderBy('id', 'desc')
                    ->get(),
                'deposited' => $total_deposited,
            ));
    }

    //Return withdrawals route
    public function withdrawals()
    {
        $withdrawals =  Wdmethod::where(function ($query) {
            $query->where('type', '=', 'withdrawal')
                ->orWhere('type', '=', 'both');
        })->where('status', 'enabled')->orderByDesc('id')->get();

        return view('user.withdrawals')
            ->with(array(
                'title' => 'Withdraw Your funds',
                'wmethods' => $withdrawals,
            ));
    }

    public function transferview()
    {
        $settings = SettingsCont::find(1);
        if (!$settings->use_transfer) {
            abort(404);
        }
        return view('user.transfer', [
            'title' => 'Send funds to a friend',
        ]);
    }

    //Subscription Trading 
    public function subtrade()
    {
        $settings = Settings::where('id', 1)->first();
        $mod = $settings->modules;
        if (!$mod['subscription']) {
            abort(404);
        }
        return view('user.subtrade')
            ->with(array(
                'title' => 'Subscription Trade',
                'subscriptions' => Mt4Details::where('client_id', auth::user()->id)->orderBy('id', 'desc')->get(),
            ));
    }


    //Main Plans route
    public function mplans()
    {
        return view('user.mplans')
            ->with(array(
                'title' => 'Main Plans',
                'plans' => Plans::where('type', 'main')->get(),
                'settings' => Settings::where('id', '1')->first(),
            ));
    }

    //My Plans route
    public function myplans($sort)
    {
        if ($sort == 'All') {
            return view('user.myplans')
                ->with(array(
                    'numOfPlan' => User_plans::where('user', Auth::user()->id)->count(),
                    'title' => 'Your packages',
                    'plans' => User_plans::where('user', Auth::user()->id)->orderByDesc('id')->paginate(10),
                    'settings' => Settings::where('id', '1')->first(),
                ));
        } else {
            return view('user.myplans')
                ->with(array(
                    'numOfPlan' => User_plans::where('user', Auth::user()->id)->count(),
                    'title' => 'Your packages',
                    'plans' => User_plans::where('user', Auth::user()->id)->where('active', $sort)->orderByDesc('id')->paginate(10),
                    'settings' => Settings::where('id', '1')->first(),
                ));
        }
    }


    public function sortPlans($sort)
    {
        return redirect()->route('myplans', ['sort' => $sort]);
    }

    public function planDetails($id)
    {
        $plan = User_plans::find($id);
        return view('user.plandetails', [
            'title' => $plan->dplan->name,
            'plan' => $plan,
            'transactions' => Tp_Transaction::where('type', 'ROI')->where('user_plan_id', $plan->id)->orderByDesc('id')->paginate(10),
        ]);
    }


    function twofa()
    {
        return view('profile.show', [
            'title' => 'Advance Security Settings',
        ]);
    }

    // Referral Page
    public function referuser()
    {
        return view('user.referuser', [
            'title' => 'Refer user',
        ]);
    }

    public function verifyaccount()
    {
        if (Auth::user()->account_verify == 'Verified') {
            abort(404, 'You do not have permission to access this page');
        }
        return view('user.verify', [
            'title' => 'Verify your Account',
        ]);
    }

    public function verificationForm()
    {
        if (Auth::user()->account_verify == 'Verified') {
            abort(404, 'You do not have permission to access this page');
        }
        return view('user.verification', [
            'title' => 'KYC Application'
        ]);
    }



    public function tradeSignals()
    {
        $settings = Settings::where('id', 1)->first();
        $mod = $settings->modules;
        if (!$mod['signal']) {
            abort(404);
        }

        $response = $this->fetctApi('/subscription', [
            'id' => auth()->user()->id
        ]);
        $res = json_decode($response);

        $responseSt = $this->fetctApi('/signal-settings');
        $info = json_decode($responseSt);

        return view('user.signals.subscribe', [
            'title' => 'Trade signals',
            'subscription' => $res->data,
            'set' => $info->data->settings,
        ]);
    }


    public function binanceSuccess()
    {
        return redirect()->route('deposits')->with('success', 'Your Deposit was successful, please wait while it is confirmed. You will receive a notification regarding the status of your deposit.');
    }

    public function binanceError()
    {
        return redirect()->route('deposits')->with('message', 'Something went wrong please try again. Contact our support center if problem persist');
    }
}