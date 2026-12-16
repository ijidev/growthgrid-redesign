 <!-- Top Up Modal -->
 <div id="topupModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Credit/Debit {{ $user->name }} account.</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <form method="post" action="{{ route('topup') }}">
                     @csrf
                     <div class="form-group">
                         <input class="form-control  " placeholder="Enter amount" type="text" name="amount"
                             required>
                     </div>
                     <div class="form-group">
                         <h5 class="">Select where to Credit/Debit</h5>
                         <select class="form-control  " name="type" required>
                             <option value="" selected disabled>Select Column</option>
                             <option value="Bonus">Bonus</option>
                             <option value="Profit">Profit</option>
                             <option value="Ref_Bonus">Ref_Bonus</option>
                             <option value="balance">Account Balance</option>
                             <option value="Deposit">Deposit</option>
                         </select>
                     </div>
                     <div class="form-group">
                         <h5 class="">Select credit to add, debit to subtract.</h5>
                         <select class="form-control  " name="t_type" required>
                             <option value="">Select type</option>
                             <option value="Credit">Credit</option>
                             <option value="Debit">Debit</option>
                         </select>
                         <small> <b>NOTE:</b> You cannot debit deposit</small>
                     </div>
                     <div class="form-group">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn " value="Submit">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /deposit for a plan Modal -->


 <!-- send a single user email Modal-->
 <div id="sendmailtooneuserModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Send Email</h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <p class="">This message will be sent to {{ $user->name }}</p>
                 <form style="padding:3px;" role="form" method="post" action="{{ route('sendmailtooneuser') }}">
                     @csrf
                     <div class=" form-group">
                         <input type="text" name="subject" class="form-control  " placeholder="Subject" required>
                     </div>
                     <div class=" form-group">
                         <textarea placeholder="Type your message here" class="form-control  " name="message" row="8"
                             placeholder="Type your message here" required></textarea>
                     </div>
                     <div class=" form-group">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn " value="Send">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /Trading History Modal -->

 <!-- Notify a single user Modal -->
 <div id="notifyuserModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Notify {{ $user->name }}</h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <p class="">This notification / announcement will be displayed on {{ $user->name }}'s
                     dashboard.</p>
                 <form style="padding:3px;" role="form" method="post" action="{{ route('notifyuser') }}">
                     @csrf
                     <div class=" form-group">
                         <h5 class=" ">Type</h5>
                         <select class="form-control  " name="type" required>
                             <option value="" selected disabled>Select type</option>
                             <option value="info">Info</option>
                             <option value="reminder">Reminder</option>
                             <option value="warning">Warning</option>
                             <option value="critical">Critical</option>
                             <option value="announcement">Announcement</option>
                         </select>
                     </div>
                     <div class=" form-group">
                         <h5 class=" ">Message</h5>
                         <textarea placeholder="Type your notification / announcement here"
                             class="form-control  " name="message" rows="6" required></textarea>
                     </div>
                     <div class=" form-group">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn " value="Send Notification">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /Notify a single user Modal -->

 <div id="TradingModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Add Trading History for {{ $user->name }} {{ $user->l_name }} </h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <form role="form" method="post" action="{{ route('addhistory') }}">
                     @csrf
                     <div class="form-group">
                         <h5 class=" ">Select Investment Plan</h5>
                         <select class="form-control  " name="plan">
                             <option value="" selected disabled>Select Plan</option>
                             @foreach ($pl as $plns)
                                 <option value="{{ $plns->name }}">{{ $plns->name }}</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Amount</h5>
                         <input type="number" name="amount" class="form-control  ">
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Type</h5>
                         <select class="form-control  " name="type">
                             <option value="" selected disabled>Select type</option>
                             <option value="Bonus">Bonus</option>
                             <option value="ROI">ROI</option>
                         </select>
                     </div>
                     <div class="form-group">
                         <input type="submit" class="btn " value="Add History">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /send a single user email Modal -->

 <!-- Edit user Modal -->
 <div id="edituser" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Edit {{ $user->name }} details.</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <form role="form" method="post" action="{{ route('edituser') }}">
                     <div class="form-group">
                         <h5 class=" ">Username</h5>
                         <input class="form-control  " id="input1" value="{{ $user->username }}" type="text"
                             name="username" required>
                         <small>Note: same username should be use in the referral link.</small>
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Fullname</h5>
                         <input class="form-control  " value="{{ $user->name }}" type="text" name="name"
                             required>
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Email</h5>
                         <input class="form-control  " value="{{ $user->email }}" type="text" name="email"
                             required>
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Phone Number</h5>
                         <input class="form-control  " value="{{ $user->phone }}" type="text" name="phone"
                             required>
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Country</h5>
                         <input class="form-control  " value="{{ $user->country }}" type="text" name="country">
                     </div>
                     <div class="form-group">
                         <h5 class=" ">Referral link</h5>
                         <input class="form-control  " value="{{ $user->ref_link }}" type="text" name="ref_link"
                             required>
                     </div>
                     <div class="form-group">
                         <input type="hidden" name="_token" value="{{ csrf_token() }}">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn " value="Update">
                     </div>
                 </form>
             </div>
             <script>
                 $('#input1').on('keypress', function(e) {
                     return e.which !== 32;
                 });
             </script>
         </div>
     </div>
 </div>
 <!-- /Edit user Modal -->

 <!-- Reset user password Modal -->
 <div id="resetpswdModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Reset Password</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <p class="">Are you sure you want to reset password for {{ $user->name }} to <span
                         class="text-primary font-weight-bolder">user01236</span></p>
                 <a class="btn " href="{{ url('admin/dashboard/resetpswd') }}/{{ $user->id }}">Reset Now</a>
             </div>
         </div>
     </div>
 </div>
 <!-- /Reset user password Modal -->

 <!-- Switch useraccount Modal -->
 <div id="switchuserModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">You are about to login as {{ $user->name }}.</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <a class="btn btn-success"
                     href="{{ url('admin/dashboard/switchuser') }}/{{ $user->id }}">Proceed</a>
             </div>
         </div>
     </div>
 </div>
 <!-- /Switch user account Modal -->

 <!-- Clear account Modal -->
 <div id="clearacctModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Clear Account</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <p class="">You are clearing account for {{ $user->name }} to {{ $settings->currency }}0.00
                 </p>
                 <a class="btn " href="{{ url('admin/dashboard/clearacct') }}/{{ $user->id }}">Proceed</a>
             </div>
         </div>
     </div>
 </div>
 <!-- /Clear account Modal -->

 <!-- Delete user Modal -->
 <div id="deleteModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">

                 <h4 class="modal-title ">Delete User</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body  p-3">
                 <p class="">Are you sure you want to delete {{ $user->name }} Account? Everything associated
                     with this account will be loss.</p>
                 <a class="btn btn-danger" href="{{ url('admin/dashboard/delsystemuser') }}/{{ $user->id }}">Yes
                     i'm sure</a>
             </div>
         </div>
     </div>
 </div>
 <!-- /Delete user Modal -->

 <!-- Upgrade signal status Modal -->
 <div id="upgradeSignalModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h4 class="modal-title ">Upgrade Signal Status for {{ $user->name }}</h4>
                 <button type="button" class="close" data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body">
                 <form method="post" action="{{ route('set.usersignal') }}">
                     @csrf
                     <div class="form-group">
                         <h5>Status</h5>
                         <select name="status" class="form-control" required>
                             <option value="" selected disabled>Select status</option>
                             <option value="off">Off</option>
                             <option value="on">On</option>
                         </select>
                     </div>
                     <div class="form-group">
                         <h5>Select Active Signal</h5>
                         <select name="signal_id" class="form-control" required>
                             <option value="" selected disabled>Select signal</option>
                             @foreach ($signals as $signal)
                                 <option value="{{ $signal->id }}">{{ $signal->name }} - {{ $settings->currency }}{{ $signal->price }}</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="form-group">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn btn-primary" value="Update">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /Upgrade signal status Modal -->

 <!-- Upgrade package Modal -->
 <div id="upgradePlanModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h4 class="modal-title ">Upgrade Package for {{ $user->name }}</h4>
                 <button type="button" class="close" data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body">
                 <form method="post" action="{{ route('set.planrequirement') }}">
                     @csrf
                     <div class="form-group">
                         <h5>Status</h5>
                         <select name="status" class="form-control" required>
                             <option value="" selected disabled>Select status</option>
                             <option value="off">Off</option>
                             <option value="on">On</option>
                         </select>
                     </div>
                     <div class="form-group">
                         <h5>Select Package</h5>
                         <select name="plan_id" class="form-control" required>
                             <option value="" selected disabled>Select package</option>
                             @foreach ($plans as $plan)
                                 <option value="{{ $plan->id }}">{{ $plan->name }} - {{ $settings->currency }}{{ $plan->price }}</option>
                             @endforeach
                         </select>
                     </div>
                     <div class="form-group">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn btn-primary" value="Update">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /Upgrade package Modal -->

 <!-- Transaction PIN Modal -->
 <div id="withdrawalPasswordModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <h4 class="modal-title ">Set Transaction PIN for {{ $user->name }}</h4>
                 <button type="button" class="close" data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body">
                 <form method="post" action="{{ route('set.withdrawalpassword') }}">
                     @csrf
                     <div class="form-group">
                         <p>This PIN will be required when {{ $user->name }} makes a withdrawal (when Transaction PIN is enabled in Website Preferences).</p>
                         <input type="password" name="withdrawal_password" class="form-control"
                             placeholder="Enter new transaction PIN" minlength="4" inputmode="numeric" required>
                     </div>
                     <div class="form-group">
                         <input type="hidden" name="user_id" value="{{ $user->id }}">
                         <input type="submit" class="btn btn-primary" value="Save">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <!-- /Withdrawal password Modal -->

 <!-- Edit notification Modal -->
 <div id="editnotificationModal" class="modal fade" role="dialog">
     <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
             <div class="modal-header ">
                 <h4 class="modal-title ">Edit Notification</strong></h4>
                 <button type="button" class="close " data-dismiss="modal">&times;</button>
             </div>
             <div class="modal-body ">
                 <form style="padding:3px;" role="form" method="post" action="{{ route('editnotification') }}">
                     @csrf
                     <div class=" form-group">
                         <h5 class=" ">Type</h5>
                         <select class="form-control  " name="type" id="edit_notify_type" required>
                             <option value="info">Info</option>
                             <option value="reminder">Reminder</option>
                             <option value="warning">Warning</option>
                             <option value="critical">Critical</option>
                             <option value="announcement">Announcement</option>
                         </select>
                     </div>
                     <div class=" form-group">
                         <h5 class=" ">Message</h5>
                         <textarea placeholder="Type your notification / announcement here"
                             class="form-control  " name="message" id="edit_notify_message" rows="6"
                             required></textarea>
                     </div>
                     <div class=" form-group">
                         <input type="hidden" name="id" id="edit_notify_id" value="">
                         <input type="submit" class="btn " value="Update Notification">
                     </div>
                 </form>
             </div>
         </div>
     </div>
 </div>
 <script>
     $('#editnotificationModal').on('show.bs.modal', function(event) {
         var data = JSON.parse($(event.relatedTarget).data('notification'));
         $('#edit_notify_id').val(data.id);
         $('#edit_notify_message').val(data.message);
         $('#edit_notify_type').val(data.type);
     });
 </script>
 <!-- /Edit notification Modal -->
