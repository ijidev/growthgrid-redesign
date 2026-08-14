<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Signal;
use App\Models\UserSignal;
use App\Models\UserPlanRequirement;
use App\Models\Plans;
use App\Models\User;
use App\Models\PlanPurchase;
use App\Models\Tp_Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SignalController extends Controller
{
    // Signals page (all signals)
    public function index()
    {
        return view('admin.signals.signals', [
            'title' => 'Signals',
            'signals' => Signal::orderByDesc('id')->get(),
            'onlyActive' => false,
        ]);
    }

    // Active signals page
    public function activeSignals()
    {
        return view('admin.signals.signals', [
            'title' => 'Active Signals',
            'signals' => Signal::where('status', 'active')->orderByDesc('id')->get(),
            'onlyActive' => true,
        ]);
    }

    // Create a signal
    public function createSignal(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required',
            'percentage' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        Signal::create([
            'name' => $request->name,
            'price' => $request->price,
            'percentage' => $request->percentage,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Signal created successfully!');
    }

    // Update a signal
    public function updateSignal(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:signals,id',
            'name' => 'required|string',
            'price' => 'required',
            'percentage' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        Signal::where('id', $request->id)->update([
            'name' => $request->name,
            'price' => $request->price,
            'percentage' => $request->percentage,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Signal updated successfully!');
    }

    // Delete a signal
    public function deleteSignal($id)
    {
        Signal::where('id', $id)->delete();
        UserSignal::where('signal_id', $id)->delete();
        return redirect()->back()->with('success', 'Signal deleted successfully!');
    }

    // Turn on/off upgrade signal for a user
    public function setUserSignal(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'signal_id' => 'required|exists:signals,id',
            'status' => 'required|in:on,off',
        ]);

        $userSignal = UserSignal::where('user_id', $request->user_id)->where('signal_id', $request->signal_id)->first();

        if ($userSignal) {
            $userSignal->update([
                'status' => $request->status,
                'purchased' => $request->status == 'off' ? false : $userSignal->purchased,
            ]);
        } else {
            UserSignal::create([
                'user_id' => $request->user_id,
                'signal_id' => $request->signal_id,
                'status' => $request->status,
            ]);
        }

        return redirect()->back()->with('success', 'Signal upgrade status updated successfully!');
    }

    // Turn on/off invest in a package notice for a user
    public function setPlanRequirement(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:plans,id',
            'status' => 'required|in:on,off',
        ]);

        $requirement = UserPlanRequirement::where('user_id', $request->user_id)->where('plan_id', $request->plan_id)->first();

        if ($requirement) {
            $requirement->update(['status' => $request->status]);
        } else {
            UserPlanRequirement::create([
                'user_id' => $request->user_id,
                'plan_id' => $request->plan_id,
                'status' => $request->status,
            ]);
        }

        return redirect()->back()->with('success', 'Package upgrade status updated successfully!');
    }

    // Set/update a user withdrawal password
    public function setWithdrawalPassword(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'withdrawal_password' => 'required|min:4',
        ]);

        $user = \App\Models\User::find($request->user_id);
        $user->update([
            'withdrawal_password' => Hash::make($request->withdrawal_password),
        ]);

        return redirect()->back()->with('success', 'Withdrawal password updated successfully!');
    }

    // All signal purchases / subscription requests
    public function signalPayments()
    {
        return view('admin.signals.payments', [
            'title' => 'Signal Payments',
            'payments' => UserSignal::with(['signal', 'user'])
                ->where(function ($q) {
                    $q->where('purchase_status', 'pending')->orWhere('purchased', true);
                })
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    // Confirm a pending signal payment
    public function confirmSignalPayment($id)
    {
        $payment = UserSignal::where('id', $id)->first();
        if (!$payment) {
            abort(404);
        }

        $payment->status = 'on';
        $payment->purchased = true;
        $payment->purchase_status = 'paid';
        $payment->save();

        return redirect()->back()->with('success', 'Signal payment confirmed. The user now has access to the signal.');
    }

    // Decline a pending signal payment
    public function declineSignalPayment($id)
    {
        $payment = UserSignal::where('id', $id)->first();
        if (!$payment) {
            abort(404);
        }

        $payment->purchased = false;
        $payment->purchase_status = 'none';
        $payment->payment_method = null;
        $payment->proof = null;
        $payment->status = 'on';
        $payment->save();

        return redirect()->back()->with('success', 'Signal payment declined. The user can submit a new payment.');
    }

    // All plan purchase / subscription requests
    public function planPayments()
    {
        return view('admin.signals.planPayments', [
            'title' => 'Plan Payments',
            'payments' => PlanPurchase::with(['plan', 'user'])
                ->where(function ($q) {
                    $q->where('purchase_status', 'pending')->orWhere('purchased', true);
                })
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    // Confirm a pending plan payment (creates the user plan)
    public function confirmPlanPayment($id)
    {
        $payment = PlanPurchase::where('id', $id)->first();
        if (!$payment) {
            abort(404);
        }

        $user = User::where('id', $payment->user_id)->first();
        $plan = Plans::where('id', $payment->plan_id)->first();
        if (!$user || !$plan) {
            abort(404);
        }

        $plan_price = $payment->amount;
        $expiration = explode(" ", $plan->expiration);
        $digit = $expiration[0];
        $frame = $expiration[1];
        $toexpire = "add" . $frame;
        $end_at = Carbon::now()->$toexpire($digit)->toDateTimeString();

        if ($plan->increment_interval == "Monthly") {
            $nextDrop = now()->addDays(27);
        } elseif ($plan->increment_interval == "Weekly") {
            $nextDrop = now()->addDays(6);
        } elseif ($plan->increment_interval == "Daily") {
            $nextDrop = now()->addHours(23);
        } elseif ($plan->increment_interval == "Hourly") {
            $nextDrop = now()->addMinutes(54);
        } elseif ($plan->increment_interval == "Every 30 Minutes") {
            $nextDrop = now()->addMinutes(24);
        } else {
            $nextDrop = now()->addMinutes(7);
        }

        $userplanid = DB::table('user_plans')->insertGetId([
            'plan' => $plan->id,
            'user' => $user->id,
            'amount' => $plan_price,
            'active' => 'yes',
            'inv_duration' => $plan->expiration,
            'expire_date' => $end_at,
            'activated_at' => Carbon::now(),
            'last_growth' => $nextDrop,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        User::where('id', $user->id)->update([
            'plan' => $plan->id,
            'user_plan' => $userplanid,
            'entered_at' => Carbon::now(),
        ]);

        Tp_Transaction::create([
            'user' => $user->id,
            'plan' => $plan->name,
            'amount' => $plan_price,
            'type' => "Plan purchase",
        ]);

        $payment->purchased = true;
        $payment->purchase_status = 'paid';
        $payment->save();

        return redirect()->back()->with('success', 'Plan payment confirmed. The user plan has been activated.');
    }

    // Decline a pending plan payment
    public function declinePlanPayment($id)
    {
        $payment = PlanPurchase::where('id', $id)->first();
        if (!$payment) {
            abort(404);
        }

        $payment->purchased = false;
        $payment->purchase_status = 'none';
        $payment->payment_method = null;
        $payment->proof = null;
        $payment->save();

        return redirect()->back()->with('success', 'Plan payment declined. The user can submit a new payment.');
    }
}
