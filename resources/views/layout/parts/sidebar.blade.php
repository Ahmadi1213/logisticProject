<ul class="nav">
  <!-- <li class="nav-item nav-category">Main</li> -->
  <li class="nav-item">
    <a href="{{url('/dashboard')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Home')</span>
    </a>
  </li>
  

     <li class="nav-item">
    <a href="{{route('universities.index')}}" class="nav-link">
   <svg width="20px" height="20px" viewBox="0 -8.14 62.451 62.451" xmlns="http://www.w3.org/2000/svg">
  <g id="Group_35" data-name="Group 35" transform="translate(-782.964 -1356.609)">
    <path id="Path_92" data-name="Path 92" d="M798.022,1369.359v23.226h.034c.353,4.555,7.685,8.2,16.7,8.2s16.347-3.641,16.7-8.2h.033v-23.226Z" fill="#d1d3d4" stroke="#231f20" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
    <path id="Path_93" data-name="Path 93" d="M843.415,1373.207l-29.225,14.6-29.227-14.6,29.227-14.6Z" fill="#ffffff" stroke="#231f20" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
    <line id="Line_40" data-name="Line 40" y1="19.235" transform="translate(784.964 1374.361)" fill="#ffffff" stroke="#231f20" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
  </g>
</svg>
      <span class="link-title" style="font-size:16px">@lang('پوهنتون')</span>
    </a>
    </li>
      <li class="nav-item">
    <a href="{{route('faculties.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title" ">پوهنحی</span>
    </a>
  </li>
     <li class="nav-item">
    <a href="{{route('departments.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title" ">دیپارتمنت</span>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{route('unit_measures.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title">واحدات اندازه گیری</span>
    </a>
  </li>
    <li class="nav-item">
    <a href="{{route('categories.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title">کتگوری</span>
    </a>
  </li>
      <li class="nav-item">
    <a href="{{route('items.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title">اجناس</span>
    </a>
  </li>
   <li class="nav-item">
    <a href="{{route('suppliers.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title">تامین کننده</span>
    </a>
  </li>
<li class="nav-item">
    <a href="{{route('warehouses.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title">گدام‌ها</span>
    </a>
  </li>
<li class="nav-item">
    <a href="{{route('purchases.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
         <polyline points="9 22 9 12 15 12 15 22"></polyline>
      </svg>
      <span class="link-title">خریدها</span>
    </a>
  </li>

  <li class="nav-item">
    <a href="{{url('/dashboard')}}" class="nav-link">
     <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
	 width="20px" height="20px" viewBox="0 0 355.939 355.94" style="enable-background:new 0 0 355.939 355.94;"
	 xml:space="preserve">
<g>
	<g>
		<path d="M351.564,159.286c2.414,0,4.371-1.957,4.371-4.372V73.449c0-9.381-7.017-18.914-15.974-21.703L192.168,5.702
			c-7.961-2.479-20.439-2.479-28.4,0L15.973,51.746C7.017,54.535,0,64.068,0,73.449v209.073c0,9.381,7.015,18.914,15.973,21.707
			l147.794,46.039c3.917,1.221,8.921,1.831,13.944,1.829c5.197,0,10.413-0.651,14.458-1.947l25.771-8.271
			c2.297-0.737,2.717-2.226,2.717-5.076l-0.48-89.991c-0.015-2.406-0.117-4.817-6.365-3.846l-9.724,1.347l22.873-47.526
			l23.191,39.315l-8.016,1.839c0,0-3.492,0.31-3.492,4.273c0,22.125-0.182,88.497-0.182,88.497c0,4.975,3.672,4.525,5.715,4.169
			l54.205-17.486c2.067-0.667,3.041-1.598,3.041-5.592l-0.416-80.349c0-5.597-2.623-6.401-5.003-6.053l-10.312,1.503l20.614-45.019
			l22.351,37.303l-9.466,1.855c-2.369,0.465-3.374,1.972-3.374,5.376v81.2c0,3.443,2.161,6.103,6.238,4.096l18.381-6.859
			c8.694-3.244,15.502-13.056,15.502-22.333v-81.399c0-2.415-1.957-4.372-4.372-4.372s-4.371,1.957-4.371,4.372v81.399
			c0,5.583-4.587,12.192-9.814,14.144l-12.821,4.784V228.9l7.197-1.409c2.647-0.518,4.742-2.11,5.746-4.366
			c1.004-2.257,0.783-4.878-0.604-7.191l-24.906-41.562c-1.508-2.515-3.812-3.873-6.312-3.737c-2.506,0.137-4.641,1.745-5.863,4.408
			l-23.433,51.185c-1.208,2.642-1.04,5.305,0.464,7.311c1.261,1.682,3.232,2.591,5.532,2.591c0.438,0,0.892-0.033,1.352-0.101
			l8.549-1.251l0.392,75.272l-45.454,14.666l0.163-79.01c0,0,3.679-0.653,5.592-1.281c2.608-0.857,4.782-2.303,5.784-4.631
			c0.998-2.327,0.772-5.017-0.621-7.38l-25.214-42.733c-1.528-2.587-3.844-3.987-6.432-3.897c-2.56,0.108-4.773,1.722-6.076,4.427
			l-25.532,53.073c-1.3,2.703-1.181,5.439,0.328,7.51c1.276,1.752,3.315,2.701,5.713,2.701c0.436,0,0.883-0.031,1.339-0.094
			l9.203-1.28l0.44,82.514l-22.402,7.188c-6.264,2.007-16.854,2.053-23.132,0.1l-147.795-46.04
			c-5.235-1.634-9.829-7.874-9.829-13.361V73.449c0-5.485,4.594-11.726,9.829-13.357l147.795-46.043
			c6.291-1.957,16.915-1.957,23.203,0l147.797,46.043c5.234,1.631,9.828,7.872,9.828,13.357v81.466
			C347.192,157.33,349.149,159.286,351.564,159.286z"/>
		<path d="M317.396,85.122l-130.271,40.583c-4.88,1.518-13.437,1.518-18.314,0L38.535,85.122c-2.305-0.72-4.756,0.565-5.473,2.873
			c-0.719,2.305,0.568,4.756,2.875,5.473l130.272,40.583c3.297,1.026,7.529,1.541,11.759,1.541s8.461-0.514,11.757-1.541
			l130.272-40.583c2.305-0.717,3.594-3.168,2.873-5.473C322.153,85.687,319.698,84.402,317.396,85.122z"/>
	</g>
</g>
</svg>
      <span class="link-title" style="font-size:16px">@lang('تدارکات')</span>
    </a>
    </li>
 
 
  <!-- <li class="nav-item">
    <a href="{{route('attachment_categories.index')}}" class="nav-link"> -->
      <!-- <i class="link-icon" data-feather="box"></i>
                -->
      <!-- <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-folder">
        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
      </svg>
      <span class="link-title" style="font-size: 16px;">@lang('layout.AttachmentCategory')</span>
    </a>
  </li> -->
  @can('referenceDepartment-list')
  <!-- <li class="nav-item">
    <a href="{{route('reference_departments.index')}}" class="nav-link">
      <i class="link-icon" data-feather="box"></i>
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-grid">
        <rect x="3" y="3" width="7" height="7"></rect>
        <rect x="14" y="3" width="7" height="7"></rect>
        <rect x="14" y="14" width="7" height="7"></rect>
        <rect x="3" y="14" width="7" height="7"></rect>
      </svg>
      <span class="link-title" style="font-size: 16px;">@lang('layout.ReferenceDepartment')</span>
    </a>
  </li> -->
  @endcan
  @can('letter-list')
  <!-- <li class="nav-item">
    <a href="{{route('letters.index')}}" class="nav-link">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-archive">
        <polyline points="21 8 21 21 3 21 3 8"></polyline>
        <rect x="1" y="3" width="22" height="5"></rect>
        <line x1="10" y1="12" x2="14" y2="12"></line>
      </svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Letters')</span>
    </a>
  </li> -->
  @endcan
  @can('message-list')
  <!-- <li class="nav-item">
    <a href="{{route('messages.index')}}" class="nav-link">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Messages')</span>
    </a>
  </li> -->
  @endcan
  @can('role-list')
  <!-- <li class="nav-item">
    <a href="{{route('roles.index')}}" class="nav-link">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-key"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Roles')</span>
    </a>
  </li> -->
  @endcan
  @can('user-list')
  <!-- <li class="nav-item">
    <a href="{{route('users.index')}}" class="nav-link">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Users')</span>
    </a>
  </li> -->
  @endcan

  <!-- <li class="nav-item">
    <a href="{{route('showBackups')}}" class="nav-link">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-database"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Backup')</span>
    </a>
  </li> -->

  @can('backup-list')
  <!-- <li class="nav-item">
    <a href="{{url('/backupmanager')}}" class="nav-link">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-database"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg>
      <span class="link-title" style="font-size:16px">@lang('layout.Backup')</span>
    </a>
  </li> -->
  @endcan
  @can('fileBackup-list')
  <!-- <li class="nav-item">
    <a href="{{route('lett.restore')}}" class="nav-link">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
      <span class="link-title" style="font-size:16px">@lang('layout.FileBackup')</span>
    </a>
  </li> -->
  @endcan


  <li class="nav-item">
    <a href="#" onclick="systemLogout(this)" class="nav-link" style="color: red;">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
        <polyline points="16 17 21 12 16 7"></polyline>
        <line x1="21" y1="12" x2="9" y2="12"></line>
      </svg>
      <span class="link-title" style="font-size:16px">@lang('layout.LogOut')</span>
    </a>
  </li>
  
  <form id="logout-form-menu" action="{{ route('logout') }}" method="POST" style="display: none;">
    {{ csrf_field() }}
  </form>



</ul>