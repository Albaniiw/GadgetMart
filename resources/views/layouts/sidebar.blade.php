<div class="iq-sidebar">
   <div class="iq-sidebar-logo d-flex justify-content-between">
      <a href="{{ route('dashboard') }}">
         <img src="{{ asset('images/logo.png') }}" class="img-fluid" alt="">
         <span>{{ config('app.name', 'Sofbox') }}</span>
      </a>
      <div class="iq-menu-bt align-self-center">
         <div class="wrapper-menu">
            <div class="line-menu half start"></div>
            <div class="line-menu"></div>
            <div class="line-menu half end"></div>
         </div>
      </div>
   </div>
   <div id="sidebar-scrollbar">
      <nav class="iq-sidebar-menu">
         <ul id="iq-sidebar-toggle" class="iq-menu">
            <li class="iq-menu-title"><i class="ri-separator"></i><span>Main</span></li>
            <li class="active">
               <a href="#dashboard" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                  <i class="ri-home-4-line"></i><span>Dashboard</span>
                  <i class="ri-arrow-right-s-line iq-arrow-right"></i>
               </a>
               <ul id="dashboard" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li class="active"><a href="{{ route('dashboard') }}">Dashboard 1</a></li>
                  <li><a href="#">Dashboard 2</a></li>
               </ul>
            </li>
            <li>
               <a href="#mailbox" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                  <i class="ri-mail-line"></i><span>Email</span>
                  <i class="ri-arrow-right-s-line iq-arrow-right"></i>
               </a>
               <ul id="mailbox" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li><a href="#">Inbox</a></li>
                  <li><a href="#">Email Compose</a></li>
               </ul>
            </li>
            <li><a href="#" class="iq-waves-effect"><i class="ri-chat-check-line"></i><span>Todo</span></a></li>
            <li>
               <a href="#user-info" class="iq-waves-effect collapsed" data-toggle="collapse" aria-expanded="false">
                  <i class="ri-user-line"></i><span>User</span>
                  <i class="ri-arrow-right-s-line iq-arrow-right"></i>
               </a>
               <ul id="user-info" class="iq-submenu collapse" data-parent="#iq-sidebar-toggle">
                  <li><a href="#">User Profile</a></li>
                  <li><a href="#">User Edit</a></li>
                  <li><a href="#">User Add</a></li>
                  <li><a href="#">User List</a></li>
               </ul>
            </li>
            <li><a href="#" class="iq-waves-effect"><i class="ri-calendar-2-line"></i><span>Calendar</span></a></li>
            <li><a href="#" class="iq-waves-effect"><i class="ri-message-line"></i><span>Chat</span></a></li>
         </ul>
      </nav>
      <div class="p-3"></div>
   </div>
</div>
