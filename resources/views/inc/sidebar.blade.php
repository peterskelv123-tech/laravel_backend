<aside class="app-sidebar sticky" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="" class="header-logo">
            <img src="{{ asset('assets/images/lawalx_logo.png')}}" alt="logo" class="desktop-logo">
            <img src="{{ asset('assets/images/lawalx_logo.png')}}" alt="logo" class="toggle-logo">
            <img src="{{ asset('assets/images/lawalx_logo.png')}}" alt="logo" class="desktop-white">
            <img src="{{ asset('assets/images/lawalx_logo.png')}}" alt="logo" class="toggle-white">
        </a>
    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">


        <!-- Staff menus -->
        <!-- Start::nav -->
      
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
            </div>
            @if(Auth::guard('user')->check())
            <ul class="main-menu">
                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Main</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide">
                    <a href="/" class="side-menu__item">
                        <svg xmlns="h/ttp://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" ><path d="M0 0h24v24H0V0z" fill="none"/><path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"/><path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"/></svg>
                        <span class="side-menu__label">Dashboard</span>
                        <span class="badge bg-success ms-auto menu-badge">1</span>
                    </a>
                </li>
                <!-- End::slide -->

                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Students</span></li>
                <!-- End::slide__category -->

            
               

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M19 5H5v14h14V5zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" opacity=".3"/><path d="M3 5v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2zm2 0h14v14H5V5zm2 5h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/></svg>
                        <span class="side-menu__label">Student</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Student</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="/process/view" class="side-menu__item">View Student By Class</a>   
                        </li>
                        @if(Auth::user()->role == "1")
                        <li class="slide">
                            <a href="/process/promote" class="side-menu__item">Promote Student</a>
                        </li>
                        @endif
                        <li class="slide">
                            <a href="/all-student" class="side-menu__item">All Student</a>
                        </li>
                        @if((string)Auth::user()->role == "1")

                        <li class="slide">
                            <a href="/process/processClearance" class="side-menu__item">Clear & Unclear Student</a>
                        </li>
                        @endif
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">EXAM AND RECORD</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M4 12c0 4.08 3.06 7.44 7 7.93V4.07C7.05 4.56 4 7.92 4 12z" opacity=".3"/><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93s3.05-7.44 7-7.93v15.86zm2-15.86c1.03.13 2 .45 2.87.93H13v-.93zM13 7h5.24c.25.31.48.65.68 1H13V7zm0 3h6.74c.08.33.15.66.19 1H13v-1zm0 9.93V19h2.87c-.87.48-1.84.8-2.87.93zM18.24 17H13v-1h5.92c-.2.35-.43.69-.68 1zm1.5-3H13v-1h6.93c-.04.34-.11.67-.19 1z"/></svg>
                        <span class="side-menu__label">Exam & Record</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        
                        <li class="slide">
                            <a href="/process/recordExam" class="side-menu__item">Record Test & Exam</a>
                        </li>
                        <li class="slide">
                            <a href="/process/scoreSheet" class="side-menu__item">Score Sheet</a>
                        </li>
                        @if(Auth::user()->role == "1")
                        <li class="slide">
                            <a href="/process/broadSheet" class="side-menu__item">Broad Sheet</a>
                        </li>
                        @endif
                    </ul>
                </li>
                <!-- End::slide -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0V0z" fill="none"/>
                        <path d="M6.26 9L12 13.47 17.74 9 12 4.53z" opacity=".3"/>
                        <path d="M19.37 12.8l-7.38 5.74-7.37-5.73L3 14.07l9 7 9-7zM12 2L3 9l1.63 1.27L12 16l7.36-5.73L21 9l-9-7zm0 11.47L6.26 9 12 4.53 17.74 9 12 13.47z"/>
                    </svg>
                        <span class="side-menu__label">Student Report</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1 mega-menu">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Student Report</a>
                        </li>
                        @if(Auth::user()->role == "1")
                        <li class="slide">
                            <a href="/process/reportSheet" class="side-menu__item">View Student Report</a>
                        </li>
                        @endif
                        <li class="slide">
                            <a href="" class="side-menu__item">Psychomotor Domain</a>
                        </li>
                        <li class="slide">
                            <a href="/process/comment" class="side-menu__item">Teachers Comment</a>
                        </li>
                       
                    </ul>
                </li>
                <!-- End::slide -->


                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">E-learning</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0V0z" fill="none"/>
                            <path d="M13 4H6v16h12V9h-5V4zm3 14H8v-2h8v2zm0-6v2H8v-2h8z" opacity=".3"/>
                            <path d="M8 16h8v2H8zm0-4h8v2H8zm6-10H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/>
                        </svg>
                        <span class="side-menu__label">E-Note</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">E-note</a>
                        </li>
                        <li class="slide">
                            <a href="/elearning/dashboard" class="side-menu__item">Add Note</a>
                        </li>
                        <li class="slide">
                            <a href="/process/enotes" class="side-menu__item">All Enotes</a>
                        </li>
                        <li class="slide">
                            <a href="/elearning/quiz" class="side-menu__item">All Quiz</a>
                        </li>
                       
                    </ul>
                </li>
                <!-- End::slide -->

                
                 <!-- Start::slide__category -->
                 <li class="slide__category"><span class="category-name">Computer Based Test</span></li>
                 <!-- End::slide__category -->
 
                 <!-- Start::slide -->
                 <li class="slide has-sub">
                     <a href="javascript:void(0);" class="side-menu__item">
                         <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M13 4H6v16h12V9h-5V4zm3 14H8v-2h8v2zm0-6v2H8v-2h8z" opacity=".3"/><path d="M8 16h8v2H8zm0-4h8v2H8zm6-10H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg>
                         <span class="side-menu__label">CBT</span>
                         <i class="fe fe-chevron-right side-menu__angle"></i>
                     </a>
                     <ul class="slide-menu child1">
                         
                         <li class="slide">
                             <a href="/cbt/dashboard" class="side-menu__item">Add Question</a>
                         </li>
                         <li class="slide">
                             <a href="/process/questions" class="side-menu__item">Question Bank</a>
                         </li>
                         @if(Auth::user()->role == "1")
                         <li class="slide">
                            <a href="/cbt/examtime" class="side-menu__item">Set Exam Time</a>
                        </li>
                        @endif
                        
                        
                     </ul>
                 </li>
                 <!-- End::slide -->
                 @if(Auth::user()->role == "1")
                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Pages</span></li>
                <!-- End::slide__category -->

                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" class="side-menu__icon" viewBox="0 0 24 24" ><g></g><g><g/><g><path d="M21,5c-1.11-0.35-2.33-0.5-3.5-0.5c-1.95,0-4.05,0.4-5.5,1.5c-1.45-1.1-3.55-1.5-5.5-1.5S2.45,4.9,1,6v14.65 c0,0.25,0.25,0.5,0.5,0.5c0.1,0,0.15-0.05,0.25-0.05C3.1,20.45,5.05,20,6.5,20c1.95,0,4.05,0.4,5.5,1.5c1.35-0.85,3.8-1.5,5.5-1.5 c1.65,0,3.35,0.3,4.75,1.05c0.1,0.05,0.15,0.05,0.25,0.05c0.25,0,0.5-0.25,0.5-0.5V6C22.4,5.55,21.75,5.25,21,5z M3,18.5V7 c1.1-0.35,2.3-0.5,3.5-0.5c1.34,0,3.13,0.41,4.5,0.99v11.5C9.63,18.41,7.84,18,6.5,18C5.3,18,4.1,18.15,3,18.5z M21,18.5 c-1.1-0.35-2.3-0.5-3.5-0.5c-1.34,0-3.13,0.41-4.5,0.99V7.49c1.37-0.59,3.16-0.99,4.5-0.99c1.2,0,2.4,0.15,3.5,0.5V18.5z"/><path d="M11,7.49C9.63,6.91,7.84,6.5,6.5,6.5C5.3,6.5,4.1,6.65,3,7v11.5C4.1,18.15,5.3,18,6.5,18 c1.34,0,3.13,0.41,4.5,0.99V7.49z" opacity=".3"/></g><g><path d="M17.5,10.5c0.88,0,1.73,0.09,2.5,0.26V9.24C19.21,9.09,18.36,9,17.5,9c-1.28,0-2.46,0.16-3.5,0.47v1.57 C14.99,10.69,16.18,10.5,17.5,10.5z"/><path d="M17.5,13.16c0.88,0,1.73,0.09,2.5,0.26V11.9c-0.79-0.15-1.64-0.24-2.5-0.24c-1.28,0-2.46,0.16-3.5,0.47v1.57 C14.99,13.36,16.18,13.16,17.5,13.16z"/><path d="M17.5,15.83c0.88,0,1.73,0.09,2.5,0.26v-1.52c-0.79-0.15-1.64-0.24-2.5-0.24c-1.28,0-2.46,0.16-3.5,0.47v1.57 C14.99,16.02,16.18,15.83,17.5,15.83z"/></g></g></svg>
                        <span class="side-menu__label">Pages</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Pages</a>
                        </li>
                        <li class="slide">
                            <a href="javascript:void(0);" data-bs-toggle="modal"
                            data-bs-target="#session" class="side-menu__item">Add Session</a>
                        </li>
                        <li class="slide">
                            <a href="javascript:void(0);" data-bs-toggle="modal"
                            data-bs-target="#class" class="side-menu__item">Add Class</a>
                        </li>
                        <li class="slide">
                            <a href="javascript:void(0);" data-bs-toggle="modal"
                            data-bs-target="#subject" class="side-menu__item">Add Subject</a>
                        </li>
                        <li class="slide">
                            <a href="/staff/profile" class="side-menu__item">My Profile</a>
                        </li>
                      
                        <li class="slide">
                            <a href="/staff" class="side-menu__item">All Staff</a>
                        </li>
                        {{-- <li class="slide">
                            <a href="settings.html" class="side-menu__item">Settings</a>
                        </li> --}}

                        <li class="slide">
                            <a href="/about/lawalx" class="side-menu__item">About LawalX</a>
                        </li>
                   
                    </ul>
                </li>
                <!-- End::slide -->

                @endif
                  
               
            </ul>
            <!-- student Menu begins -->
            @elseif( Auth::guard('student')->check())
               <!-- Start::slide__category -->
               <ul class="main-menu">
               <li class="slide__category"><span class="category-name">Main</span></li>
               <!-- End::slide__category -->

               <!-- Start::slide -->
               <li class="slide">
                   <a href="/student/dashboard" class="side-menu__item">
                       <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" ><path d="M0 0h24v24H0V0z" fill="none"/><path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"/><path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"/></svg>
                       <span class="side-menu__label">Dashboard</span>
                       <span class="badge bg-success ms-auto menu-badge">1</span>
                   </a>
               </li>
               <!-- End::slide -->
                <!-- Start::slide -->
                <li class="slide">
                    <a href="/student/report" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" ><path d="M0 0h24v24H0V0z" fill="none"/><path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3"/><path d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z"/></svg>
                        <span class="side-menu__label">My Result</span>
                        <span class="badge bg-success ms-auto menu-badge">1</span>
                    </a>
                </li>
                <!-- End::slide -->
                <!-- Start::slide -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M19 5H5v14h14V5zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" opacity=".3"/><path d="M3 5v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2zm2 0h14v14H5V5zm2 5h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/></svg>
                        <span class="side-menu__label">Take a Lesson</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Take a Lesson</a>
                        </li>
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">Term
                                <i class="fe fe-chevron-right side-menu__angle"></i></a>
                            <ul class="slide-menu child2">
                                <li class="slide">
                                    <a href="/student/lesson/First" class="side-menu__item">First Term</a>
                                </li>
                                <li class="slide">
                                    <a href="/student/lesson/Second" class="side-menu__item">Second Term</a>
                                </li>
                                <li class="slide">
                                    <a href="/student/lesson/Third" class="side-menu__item">Third Term</a>
                                </li>
                              
                               
                            </ul>
                        </li>
                       
                    </ul>
                </li>
                <!-- End::slide -->



                         <!-- Start::slide -->
                        <li class="slide has-sub">
                            <a href="javascript:void(0);" class="side-menu__item">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"><path d="M0 0h24v24H0V0z" fill="none"/><path d="M19 5H5v14h14V5zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" opacity=".3"/><path d="M3 5v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2zm2 0h14v14H5V5zm2 5h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/></svg>
                                 <span class="side-menu__label">Computer Based Test</span>
                                    <i class="fe fe-chevron-right side-menu__angle"></i>
                                    </a>
                                    <ul class="slide-menu child1">
                                        <li class="slide side-menu__label1">
                                            <a href="javascript:void(0);">Computer Based Test</a>
                                        </li>
                                        <li class="slide has-sub">
                                            <a href="javascript:void(0);" class="side-menu__item">Term
                                                <i class="fe fe-chevron-right side-menu__angle"></i></a>
                                            <ul class="slide-menu child2">
                                                <li class = "slide has-sub">
                                                    <a href="javascript:void(0);" class="side-menu__item">First Term
                                                        <i class="fe fe-chevron-right side-menu__angle"></i></a>
                                                        <ul class="slide-menu child2">
                                                            <li class="slide">
                                                                <a href="/student/cbt/1/first" class="side-menu__item">First Test</a>
                                                            </li>
                                                            <li class="slide">
                                                                <a href="/student/cbt/1/second" class="side-menu__item">Second Test</a>
                                                            </li>
                                                            <li class="slide">
                                                                <a href="/student/cbt/1/exam" class="side-menu__item">Exam</a>
                                                            </li>
                                                        </ul>
                                                </li>
                                                <li class = "slide has-sub">
                                                    <a href="javascript:void(0);" class="side-menu__item">Second Term
                                                        <i class="fe fe-chevron-right side-menu__angle"></i></a>
                                                        <ul class="slide-menu child2">
                                                            <li class="slide">
                                                                <a href="/student/cbt/2/first" class="side-menu__item">First Test</a>
                                                            </li>
                                                            <li class="slide">
                                                                <a href="/student/cbt/2/second" class="side-menu__item">Second Test</a>
                                                            </li>
                                                            <li class="slide">
                                                                <a href="/student/cbt/2/exam" class="side-menu__item">Exam</a>
                                                            </li>
                                                        </ul>
                                                </li>
                                                <li class = "slide has-sub">
                                                    <a href="javascript:void(0);" class="side-menu__item">Third Term
                                                        <i class="fe fe-chevron-right side-menu__angle"></i></a>
                                                        <ul class="slide-menu child2">
                                                            <li class="slide">
                                                                <a href="/student/cbt/3/first" class="side-menu__item">First Test</a>
                                                            </li>
                                                            <li class="slide">
                                                                <a href="/student/cbt/3/second" class="side-menu__item">Second Test</a>
                                                            </li>
                                                            <li class="slide">
                                                                <a href="/student/cbt/3/exam" class="side-menu__item">Exam</a>
                                                            </li>
                                                        </ul>
                                                </li>
                                              
                                               
                                            </ul>
                                        </li>
                                       
                                    </ul>
                                </li>
                                <!-- End::slide -->

            </ul>
        @endif
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
        </nav>
        <!-- End::nav -->

        <!-- student menus -->
        




    </div>
    <!-- End::main-sidebar -->

</aside>





