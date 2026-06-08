@extends('hospital/frame/frame')

@section('page_title','PGH Portal')

@section('page_type',"Specialties & Departments")

<!-----------------------link---------------------->

@section('links')

<li class="link_item">
    <a href="{{url('/admin/home/')}}" class="link">
        <i class="link_icons fas fa-th"></i>
        <span class="link_name"> Dashboard </span>
    </a>
</li>

<li class="link_item">
    <a href="{{url('/admin/log/')}}" class="link">
        <i class="link_icons fas fa-clipboard-list"></i>
        <span class="link_name"> Logs </span>
    </a>
</li>

<li class="link_item">
    <a href="#" class="link" onclick="toggleSubLinkContainer(); return false;">
        <i class="link_icons fas fa-users"></i>
        <span class="link_name"> Employees </span>
    </a>
</li>

<div class="sub_link_item disNone" id="subLinkContainer">

    <li class="link_item">
        <a href="{{url('/admin/doctor/list')}}" class="link2">
            <i class="link_icons fas fa-user-md"></i>
            <span class="link_name"> Doctors </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/accountant/list')}}" class="link2">
            <i class="link_icons fas fa-user-tie"></i>
            <span class="link_name"> Accountants </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/receptionist/list')}}" class="link2">
            <i class="link_icons fas fa-user"></i>
            <span class="link_name"> Receptionists </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/nurse/list')}}" class="link2">
            <i class="link_icons fas fa-user-nurse"></i>
            <span class="link_name"> Nurses </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/ot/list')}}" class="link2">
            <i class="link_icons fas fa-user"></i>
            <span class="link_name"> OT Operators </span>
        </a>
    </li>

</div>

<li class="link_item">
    <a href="#" class="link" onclick="toggleSubLinkContainer2(); return false;">
        <i class="link_icons fas fa-bed"></i>
        <span class="link_name"> Wards </span>
    </a>
</li>

<div class="sub_link_item disNone" id="subLinkContainer2">

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Ward'.'/'.'Male')}}" class="link2">
            <i class="link_icons fas fa-male"></i>
            <span class="link_name"> Male </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Ward'.'/'.'Female')}}" class="link2">
            <i class="link_icons fas fa-female"></i>
            <span class="link_name"> Female </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Ward'.'/'.'Child')}}" class="link2">
            <i class="link_icons fas fa-child"></i>
            <span class="link_name"> Child </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Ward'.'/'.'Maternity')}}" class="link2">
            <i class="link_icons fas fa-baby"></i>
            <span class="link_name"> Maternity </span>
        </a>
    </li>

</div>

<li class="link_item">
    <a href="#" class="link" onclick="toggleSubLinkContainer3(); return false;">
        <i class="link_icons fas fa-door-open"></i>
        <span class="link_name"> Cabins </span>
    </a>
</li>

<div class="sub_link_item disNone" id="subLinkContainer3">

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Cabin'.'/'.'Normal')}}" class="link2">
            <i class="link_icons fas fa-bed"></i>
            <span class="link_name"> Normal </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Cabin'.'/'.'AC')}}" class="link2">
            <i class="link_icons fas fa-wind"></i>
            <span class="link_name"> AC </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/bed/list/'.'Cabin'.'/'.'Double AC')}}" class="link2">
            <i class="link_icons fas fa-snowflake"></i>
            <span class="link_name"> Double AC </span>
        </a>
    </li>

</div>

<li class="link_item">
    <a href="#" class="link" onclick="toggleSubLinkContainer4(); return false;">
        <i class="link_icons fas fa-vials"></i>
        <span class="link_name"> Tests </span>
    </a>
</li>

<div class="sub_link_item disNone" id="subLinkContainer4">

    <li class="link_item">
        <a href="{{url('/admin/test/list/'.'Pathology')}}" class="link2">
            <i class="link_icons fas fa-tint"></i>
            <span class="link_name"> Pathology </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/test/list/'.'Hormone')}}" class="link2">
            <i class="link_icons fas fa-dna"></i>
            <span class="link_name"> Hormone </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/test/list/'.'Ultrasonography')}}" class="link2">
            <i class="link_icons fas fa-wave-square"></i>
            <span class="link_name"> Ultrasonography </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/test/list/'.'X-Ray')}}" class="link2">
            <i class="link_icons fas fa-x-ray"></i>
            <span class="link_name"> X-Ray </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/test/list/'.'Dental')}}" class="link2">
            <i class="link_icons fas fa-tooth"></i>
            <span class="link_name"> Dental </span>
        </a>
    </li>

    <li class="link_item">
        <a href="{{url('/admin/test/list/'.'Others')}}" class="link2">
            <i class="link_icons fas fa-vial"></i>
            <span class="link_name"> Others </span>
        </a>
    </li>

</div>

<li class="link_item">
    <a href="{{url('/admin/specialties')}}" class="link">
        <i class="link_icons fas fa-hospital-symbol"></i>
        <span class="link_name"> Specialties </span>
    </a>
</li>

<li class="link_item">
    <a href="{{url('/admin/show/services')}}" class="link">
        <i class="link_icons fas fa-stethoscope"></i>
        <span class="link_name"> Other Services </span>
    </a>
</li>

@endsection

<!--------------------link end---------------------->

<!-----------------------mobile link---------------------->

@section('mobile_links')

<div id="myLinks" class="mobile_links">
    <a class="mobile_link" href="{{url('/admin/home/')}}">Dashboard</a>
    <a class="mobile_link" href="{{url('/admin/log/')}}">Logs</a>
    <a class="mobile_link" href="{{url('/admin/doctor/list')}}">Doctors</a>
    <a class="mobile_link" href="{{url('/admin/accountant/list')}}">Accountants</a>
    <a class="mobile_link" href="{{url('/admin/receptionist/list')}}">Receptionists</a>
    <a class="mobile_link" href="{{url('/admin/nurse/list')}}">Nurses</a>
    <a class="mobile_link" href="{{url('/admin/ot/list')}}">OT Operators</a>
    <a class="mobile_link" href="{{url('/admin/specialties')}}">Specialties</a>
    <a class="mobile_link" href="{{url('/admin/show/services')}}">Other Services</a>
</div>

@endsection

<!--------------------mobile link end---------------------->

<!-----------------------content---------------------->

@section('content')

    {{-- ===== SEARCH + ADD BAR ===== --}}

    <div class="patient_form_element_one_is_to_btn" style="margin-bottom:4px;">
        <input type="text"
               id="specialtySearch"
               class="input"
               placeholder="Search specialties..."
               oninput="filterSpecialties(this.value)"
               autocomplete="off">
        <a href="#" onclick="toggleAddForm(event)" class="btn form_btn" title="Add new specialty">
            <i class="fas fa-plus log_out_btn text_center"></i>
        </a>
    </div>

    {{-- Inline add form — hidden until "+" is clicked --}}
    <div id="addSpecialtyWrap" class="disNone" style="margin-bottom:6px;">
        <form action="{{url('/admin/specialty/add')}}" method="post">
        @csrf
            <div class="patient_form_element_one_is_to_btn">
                <input type="text"
                       name="specialty_name"
                       id="newSpecialtyInput"
                       class="input"
                       placeholder="e.g. Cardiology"
                       required>
                <button type="submit" class="btn form_btn" title="Save">
                    <i class="fas fa-check log_out_btn text_center"></i>
                </button>
                <a href="#" onclick="toggleAddForm(event)" class="btn form_btn" title="Cancel" style="background:#b44;">
                    <i class="fas fa-times log_out_btn text_center"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="purple_line"></div>
    <div class="gap"></div>

    {{-- ===== SPECIALTY LIST ===== --}}

    <div class="content_container_bg_less_thin">
        <span></span>
        <p><b>All Specialties</b></p>
        <span></span>
    </div>

    <table class="frame_table">

        <tr class="frame_header">
            <th width="5%"  class="frame_header_item">S/N</th>
            <th width="62%" class="frame_header_item">Specialty Name</th>
            <th width="13%" class="frame_header_item">Depts</th>
            <th width="10%" colspan="2" class="frame_header_item">Actions</th>
        </tr>

        @php $serial = 1; @endphp
        @foreach($specialties as $sp)

        @php
            $deptCount = \Illuminate\Support\Facades\DB::table('departments')
                ->where('specialty_id', $sp->id)->count();
        @endphp

            <tr class="frame_rows specialty-row" data-name="{{strtolower($sp->Specialty)}}">

                <td width="5%"  class="frame_data" data-label="S/N">{{$serial++}}</td>

                <td width="62%" class="frame_data" data-label="Specialty">
                    {{$sp->Specialty}}
                </td>

                <td width="13%" class="frame_data text_center" data-label="Depts">
                    <a href="{{url('/admin/specialty/'.$sp->id)}}"
                       title="Manage departments for {{$sp->Specialty}}">
                        <span class="sp_badge {{$deptCount > 0 ? 'sp_badge_has' : ''}}">{{$deptCount}}</span>
                    </a>
                </td>

                <td width="5%" class="frame_action" data-label="Edit">
                    <a href="{{url('/admin/specialty/'.$sp->id)}}" title="Edit specialty & departments">
                        <i class="fas fa-pen table_btn_yellow"></i>
                    </a>
                </td>

                <td width="5%" class="frame_action" data-label="Delete">
                    <a href="{{url('/admin/specialty/delete/'.$sp->id)}}" title="Delete specialty">
                        <i class="fas fa-minus-circle table_btn_red"></i>
                    </a>
                </td>

            </tr>

        @endforeach

    </table>

    {{-- Specialty delete modal --}}
    @if(Session::get('modal')=='on' && Session::get('modal_type')=='specialty')
    <div class="modal">
        <p class="modal_title">Notice</p>
        <div class="modal_body">
            <p>Warning: All departments under this specialty will be unlinked.</p>
            <p>Do you want to proceed?</p>
            <div class="gap"></div>
            <div class="modal_btn">
                <a class="modal_yes" href="{{url('/admin/specialty/delete/confirm')}}">Yes</a>
                <a class="modal_no"  href="{{url('/admin/specialty/delete/cancel')}}">No</a>
            </div>
        </div>
    </div>
    @endif

    <style>
        .sp_badge {
            display: inline-block;
            background: #5c5fa0;
            color: #fff;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            line-height: 26px;
            text-align: center;
            font-size: 0.78rem;
            font-weight: 700;
            transition: background 0.15s;
        }
        .sp_badge_has  { background: #7b5ea7; }
        .sp_badge:hover { background: #4a9e7a; }
    </style>

    <script>
        /* Toggle the inline add-specialty form */
        function toggleAddForm(e) {
            e.preventDefault();
            var wrap = document.getElementById('addSpecialtyWrap');
            if (wrap.classList.contains('disNone')) {
                wrap.classList.remove('disNone');
                document.getElementById('newSpecialtyInput').focus();
            } else {
                wrap.classList.add('disNone');
            }
        }

        /* Live search — filters specialty rows as the user types */
        function filterSpecialties(q) {
            q = q.toLowerCase().trim();
            document.querySelectorAll('tr.specialty-row').forEach(function(row) {
                var name = row.getAttribute('data-name') || '';
                row.style.display = (!q || name.includes(q)) ? '' : 'none';
            });
        }
    </script>

@endsection

<!--------------------content end---------------------->
