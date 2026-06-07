@extends('hospital/frame/frame')

@section('page_title','PGH Portal')

@section('page_type','Reception (Patients List)')






<!-----------------------link---------------------->

@section('links')

<li class="link_item">
    <a href="{{url('/reception/home/')}}" class="link">
        <i class="link_icons fas fa-window-maximize"></i>
        <span class="link_name"> Patient Entry </span>
    </a>
</li>

<li class="list_item">
    <a href="{{url('/reception/emergency/')}}" class="link">
        <i class="link_icons fas fa-first-aid"></i>
        <span class="link_name"> Emergency </span>
    </a>
</li>

<li class="list_item">
    <a href="{{url('/reception/patient_list/'.Session::get('DATE_TODAY'))}}" class="link">
        <i class=" link_icons fas fa-th-list"></i>
        <span class="link_name"> Daily Summary </span>
    </a>
</li>

<li class="list_item">
    <a href="{{url('/reception/invoice_list/appointment/')}}" class="link">
        <i class="link_icons fas fa-file-invoice"></i>
        <span class="link_name"> Generate Invoice </span>
    </a>
</li>

@endsection

<!--------------------link end---------------------->






<!-----------------------mobile link---------------------->

@section('mobile_links')

<div id="myLinks" class="mobile_links">
    <a class="mobile_link" href="{{url('/reception/home/')}}">Patient Entry</a>
    <a class="mobile_link" href="{{url('/reception/emergency/')}}">Emergency</a>
    <a class="mobile_link" href="{{url('/reception/patient_list/'.Session::get('DATE_TODAY'))}}">Daily Summary</a>
    <a class="mobile_link" href="{{url('/reception/invoice_list/appointment/')}}">Generate Invoice</a>
</div>

@endsection

<!--------------------mobile link end---------------------->







<!-----------------------content---------------------->

@section('content')





                @if(Session::has('PAYMENT_MARKED'))
                <div id="payment_toast" style="position:fixed;top:24px;right:24px;background:#27ae60;color:#fff;padding:16px 22px;border-radius:10px;z-index:9999;box-shadow:0 6px 20px rgba(0,0,0,0.25);min-width:260px;max-width:320px;line-height:1.6;">
                    <div style="font-size:15px;font-weight:bold;margin-bottom:4px;">&#10003; Payment Received</div>
                    <div style="font-size:13px;">Patient: <b>{{Session::get('PAYMENT_MARKED')['patient_id']}}</b></div>
                    <div style="font-size:13px;">Amount: <b>&#8377; {{Session::get('PAYMENT_MARKED')['amount']}}</b></div>
                    <div style="font-size:12px;margin-top:6px;opacity:0.9;">Invoice ready in <b>Generate Invoice</b> section.</div>
                </div>
                <script>
                    setTimeout(function(){
                        var t = document.getElementById('payment_toast');
                        if(t){ t.style.transition='opacity 0.5s'; t.style.opacity='0'; setTimeout(function(){ t.style.display='none'; },500); }
                    }, 5000);
                </script>
                {{-- Clear the key after rendering so the toast shows only once.
                     This also wipes any stale persistent key left by the old
                     (pre-flash) controller code. --}}
                @php session()->forget('PAYMENT_MARKED'); @endphp
                @endif

                <div class="patient_and_doctor_info_one_is_to_one">

                    <p class="content_container_bg_less_thin text_center alert_msg">
                        You've collected : &#8377; {{Session::get('collection')}}
                    </p>

                    <form action="{{url('/reception/filter/summary/')}}" method="post" class="content_container_white_super_thin center_self">
                    @csrf

                        <div class="patient_form_element_three_is_to_one">

                            <input type="date" class="input" name="summary_date" value="{{Session::get('DATE_TODAY')}}" required>
                            <button type="submit" class="btn form_btn" name="search_summary">Filter</button>

                        </div>

                    </form>



                </div>





                <table class="frame_table">

                    <tr class="frame_header">
                        <th width="5%" class="frame_header_item">S/N</th>
                        <th width="50%" class="frame_header_item">Transaction Message</th>
                        <th width="15%" class="frame_header_item">Appt. Date</th>
                        <th width="10%" class="frame_header_item">Status</th>
                        <th width="20%" class="frame_header_item">Amount Collected</th>
                    </tr>

                    <?php $serial = 1; ?>
                    @foreach($doctor as $list)

                    <tr class="frame_rows">
                        <td class="frame_data" data-label="S/N"><?php echo $serial; $serial++; ?></td>
                        <td class="frame_data text_left" data-label="Transaction Message">Appointment for {{$list->P_ID}} with {{$list->D_ID}}.</td>
                        <td class="frame_data" data-label="Appt. Date">{{$list->Ap_Date}}</td>
                        <td class="frame_data" data-label="Status">
                            @if($list->Payment_Status == 'Paid')
                                <span style="color:#27ae60;font-weight:bold;">PAID</span>
                            @else
                                <form action="{{url('/reception/payment/mark-paid')}}" method="POST" style="display:inline;" id="pay_form_{{$list->AI_ID}}">
                                    @csrf
                                    <input type="hidden" name="ai_id" value="{{$list->AI_ID}}">
                                    <input type="hidden" name="redirect_date" value="{{Session::get('DATE_TODAY')}}">
                                    <button type="button"
                                        onclick="confirmMarkPaid({{$list->AI_ID}}, '{{$list->P_ID}}', '{{$list->Final_Fee}}')"
                                        style="background:#e74c3c;color:#fff;border:none;border-radius:5px;padding:3px 10px;font-weight:bold;cursor:pointer;font-size:12px;">
                                        DUE
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="frame_data text_right" data-label="Amount Collected">
                            @if($list->Payment_Status == 'Paid')
                                {{$list->Final_Fee}}
                            @else
                                <span style="color:#e74c3c;">—</span>
                            @endif
                        </td>
                    </tr>

                    @endforeach

                    @foreach($result as $list)

                    <tr class="frame_rows">
                        <td class="frame_data" data-label="S/N"><?php echo $serial; $serial++; ?></td>
                        <td class="frame_data text_left" data-label="Transaction Message">{{$list->Message}}</td>
                        <td class="frame_data" data-label="Appt. Date">{{$list->Entry_Date}}</td>
                        <td class="frame_data" data-label="Status"><span style="color:#27ae60;font-weight:bold;">PAID</span></td>
                        <td class="frame_data text_right" data-label="Amount Collected">{{$list->Credit}}</td>
                    </tr>

                    @endforeach

                </table>













<!-- Payment confirmation modal -->
<div id="pay_modal_backdrop" onclick="closePayModal()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:10000;"></div>
<div id="pay_modal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:12px;padding:30px 28px;z-index:10001;min-width:300px;max-width:360px;box-shadow:0 8px 32px rgba(0,0,0,0.22);text-align:center;">
    <div style="font-size:18px;font-weight:bold;color:#3d6b68;margin-bottom:10px;">Confirm Payment</div>
    <div style="font-size:13px;color:#555;margin-bottom:6px;">Patient: <b id="modal_pid"></b></div>
    <div style="font-size:15px;color:#27ae60;font-weight:bold;margin-bottom:18px;">&#8377; <span id="modal_fee"></span></div>
    <div style="font-size:12px;color:#888;margin-bottom:22px;">This action cannot be undone.</div>
    <div style="display:flex;gap:12px;justify-content:center;">
        <button onclick="closePayModal()" style="padding:9px 22px;border-radius:7px;border:1px solid #ccc;background:#f5f5f5;cursor:pointer;font-size:14px;color:#555;">Cancel</button>
        <button id="modal_confirm_btn" onclick="submitPayForm()" style="padding:9px 22px;border-radius:7px;border:none;background:#5C8D89;color:#fff;cursor:pointer;font-size:14px;font-weight:bold;">Yes, Mark Paid</button>
    </div>
</div>

<script>
var _currentPayFormId = null;

function confirmMarkPaid(aiId, pId, fee) {
    _currentPayFormId = 'pay_form_' + aiId;
    document.getElementById('modal_pid').textContent  = pId;
    document.getElementById('modal_fee').textContent  = fee;
    document.getElementById('pay_modal_backdrop').style.display = 'block';
    document.getElementById('pay_modal').style.display           = 'block';
}

function closePayModal() {
    document.getElementById('pay_modal_backdrop').style.display = 'none';
    document.getElementById('pay_modal').style.display           = 'none';
    _currentPayFormId = null;
}

function submitPayForm() {
    if (_currentPayFormId) {
        document.getElementById(_currentPayFormId).submit();
    }
}
</script>

@endsection

<!--------------------content end---------------------->