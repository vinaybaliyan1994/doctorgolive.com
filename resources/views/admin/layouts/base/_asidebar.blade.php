         <!-- START SIDEBAR-->
         <nav class="page-sidebar" id="sidebar">
             <div id="sidebar-collapse">
                 <div class="admin-block d-flex">
                     <div>
                         <img class="img-circle"
                             src="{{ asset(auth()->user()->profile ? 'profile/' . auth()->user()->profile : '/admin/assets/img/admin-avatar.png') }}"
                             width="45px" />
                     </div>
                     <div class="admin-info">
                         <div class="font-strong"> {{ user() != '' ? user()->name : '' }} </div><small>
                             {{ getRole(auth()->user()->role_id) != '' ? getRole(auth()->user()->role_id)->role : '' }}
                         </small>
                     </div>
                 </div>
                 <ul class="side-menu metismenu">
                     <li>
                         <a class="active" href="{{ route('dashboard') }}"><i class="sidebar-item-icon fa fa-th-large"></i>
                             <span class="nav-label">Dashboard</span>
                         </a>
                     </li>

                     {{-- <li
                         class="{{ request()->segment(2) == 'menus' || request()->segment(2) == 'media' ? 'active' : '' }}">
                         <a href="javascript:;"><i class="sidebar-item-icon fa fa-bookmark"></i>
                             <span class="nav-label">Header</span><i class="fa fa-angle-left arrow"></i></a>
                         <ul class="nav-2-level collapse">

                             <li>
                                 <a href="{{ url('admin/media/list') }}"><i class="bx bx-right-arrow-alt"></i>Media
                                     & Icons</a>
                             </li>
                              <li>
                                 <a href="{{ route('sliders.index') }}"><i class="bx bx-right-arrow-alt"></i>Manage
                                     slider</a>
                             </li>

                         </ul>
                     </li> --}}
                     @foreach (getModules() as $module)
                         <li class="{{ request()->segment(2) == $module->name ? 'active' : '' }} ">
                             <a href="javascript:;"><i class="sidebar-item-icon fa fa-bookmark"></i>
                                 <span class="nav-label"> {{ ucfirst($module->title) }}
                                     {{-- {{ \App\Models\BlogPost::where('status', 'draft')->count() }} --}}
                                 </span><i class="fa fa-angle-left arrow"></i>
                             </a>

                             <ul
                                 class="nav-2-level collapse  {{ request()->segment(2) == $module->name ? 'mm-collapse mm-show' : '' }}">
                                 {{-- Parent  --}}
                                 <li>
                                     <a href="{{ route('module.index', ['module' => $module->name]) }}"
                                         class="{{ request()->segment(2) == $module->name ? 'link-active' : '' }}">
                                         <i class="bx bx-right-arrow-alt"></i> List
                                     </a>
                                 </li>

                                 {{-- Child  - --}}
                                 @foreach (getModulesChild($module->id) as $module)
                                     <li>
                                         <a href="{{ route('module.index', ['module' => $module->name]) }}"
                                             class="{{ request()->segment(2) == $module->name ? 'link-active' : '' }}">
                                             <i class="bx bx-right-arrow-alt"></i> {{ ucfirst($module->title) }}
                                         </a>
                                     </li>
                                 @endforeach
                             </ul>
                         </li>
                     @endforeach

                     <li>
                         <a href="{{ route('DoctorEnquiryIndex') }}"
                             class="{{ request()->segment(2) == 'enquiries' ? 'link-active' : '' }}">
                             <i class="sidebar-item-icon fa fa-envelope"></i> Doctor Enquiries
                         </a>
                     </li>
                     <li>
                         <a href="{{ route('ContactEnquiryIndex') }}">
                             <i class="sidebar-item-icon fa fa-envelope"></i>
                             <div class="menu-title">Contact Enquiry</div>
                         </a>
                     </li>
                     {{-- <li>
                         <a href="{{ url('admin/enquiries/list') }}"><i
                                 class="sidebar-item-icon fa fa-shopping-bag"></i>
                             <span class="nav-label">Enquiries</a>
                     </li>

                     <li>
                         <a href="{{ route('modules.index') }}"><i
                                 class="sidebar-item-icon fa fa-shopping-bag"></i>
                             <span class="nav-label">Modules</a>
                     </li>
                     <li>
                         <a href="javascript:;"><i class="sidebar-item-icon fa fa-sitemap"></i>
                             <span class="nav-label">Roles</span><i class="fa fa-angle-left arrow"></i></a>
                         <ul class="nav-2-level collapse">
                             <li>
                                 <a href="{{ url('admin/roles/list') }}">Roles</a>
                             </li>
                             <li> <a href="{{ url('admin/users/list') }}">Users</a> </li>
                         </ul>
                     </li> --}}
                 </ul>
             </div>
         </nav>
         <!-- END SIDEBAR-->
