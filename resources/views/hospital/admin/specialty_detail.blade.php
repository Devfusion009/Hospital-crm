@extends('hospital/frame/frame')

@section('page_title','PGH Portal')

@section('page_type', $specialty->Specialty)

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

    {{-- Back button --}}
    <div style="margin-bottom:8px;">
        <a href="{{url('/admin/specialties')}}"
           title="Back to Specialties"
           style="display:inline-flex; align-items:center; justify-content:center;
                  width:30px; height:30px; border-radius:50px;
                  background-color:#74B498; color:#fff; text-decoration:none;
                  font-size:1rem;">
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>

    {{-- Rename specialty --}}
    <form action="{{url('/admin/specialty/edit/'.$specialty->id)}}" method="post">
    @csrf
        <div class="patient_form_element_one_is_to_btn" style="margin-bottom:4px;">
            <input type="text"
                   name="specialty_name"
                   class="input"
                   value="{{$specialty->Specialty}}"
                   placeholder="Specialty name"
                   required>
            <button type="submit" class="btn form_btn" title="Save name">
                <i class="fas fa-save log_out_btn text_center"></i>
            </button>
        </div>
    </form>

    <div class="purple_line" style="margin:8px 0;"></div>

    {{-- Departments header + add form --}}
    <p style="font-size:0.88rem; font-weight:bold; color:#444; margin-bottom:6px;">Departments</p>

    <form action="{{url('/admin/department/add')}}" method="post">
    @csrf
        <input type="hidden" name="specialty_id" value="{{$specialty->id}}">
        <div class="patient_form_element_one_is_to_btn" style="margin-bottom:8px;">
            <input type="text"
                   name="department_name"
                   class="input"
                   placeholder="New department name"
                   autocomplete="off"
                   required>
            <button type="submit" class="btn form_btn" title="Add department">
                <i class="fas fa-plus log_out_btn text_center"></i>
            </button>
        </div>
    </form>

    {{-- Department list --}}
    <table class="frame_table">

        <tr class="frame_header">
            <th width="5%"  class="frame_header_item">S/N</th>
            <th width="80%" class="frame_header_item">Department / Unit</th>
            <th width="15%" colspan="2" class="frame_header_item">Actions</th>
        </tr>

        @forelse($departments as $i => $dept)

        <form action="{{url('/admin/department/edit/'.$dept->id)}}" method="post">
        @csrf
            <input type="hidden" name="specialty_id" value="{{$specialty->id}}">
            <tr class="frame_rows">
                <td width="5%"  class="frame_data" data-label="S/N">{{$i + 1}}</td>
                <td width="80%" class="frame_data" data-label="Department">
                    <input type="text"
                           class="input_less_2 flexible textFix"
                           name="department_name"
                           value="{{$dept->Department}}">
                </td>
                <td width="5%" class="frame_action" data-label="Save">
                    <button type="submit" class="btn transparent" title="Save">
                        <i class="fas fa-pen table_btn_yellow"></i>
                    </button>
                </td>
                <td width="5%" class="frame_action" data-label="Delete">
                    <a href="{{url('/admin/department/delete/'.$dept->id)}}" title="Delete department">
                        <i class="fas fa-minus-circle table_btn_red"></i>
                    </a>
                </td>
            </tr>
        </form>

        @empty

        <tr class="frame_rows">
            <td colspan="4" class="frame_data text_center">
                No departments yet &mdash; add one above.
            </td>
        </tr>

        @endforelse

    </table>

    {{-- Department delete modal --}}
    @if(Session::get('modal')=='on' && Session::get('modal_type')=='department')
    <div class="modal">
        <p class="modal_title">Notice</p>
        <div class="modal_body">
            <p>Warning: This is a destructive &amp; irreversible action.</p>
            <p>Delete this department?</p>
            <div class="gap"></div>
            <div class="modal_btn">
                <a class="modal_yes" href="{{url('/admin/department/delete/confirm')}}">Yes</a>
                <a class="modal_no"  href="{{url('/admin/department/delete/cancel')}}">No</a>
            </div>
        </div>
    </div>
    @endif

@endsection

<!--------------------content end---------------------->
