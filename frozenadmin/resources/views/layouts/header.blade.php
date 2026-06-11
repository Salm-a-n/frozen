<header class="nxl-header" style="background: transparent !important; border: none !important; box-shadow: none !important; padding-top: 15px;">
    <div class="header-wrapper d-flex justify-content-between align-items-center w-100 px-4">
        
        <div></div>

        <div class="header-right ms-auto d-flex align-items-center gap-3">
            
            <a href="#" id="mobile-toggle-btn" class="d-lg-none text-dark p-2 bg-white rounded shadow-sm" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
                <i class="feather-menu fs-4"></i>
            </a>

            <div class="nxl-h-item d-none d-md-flex">
                <div class="full-screen-switcher">
                    <a href="javascript:void(0);" class="nxl-head-link me-0 text-dark"
                        onclick="$('body').fullScreenHelper('toggle');">
                        <i class="feather-maximize maximize fs-4"></i>
                        <i class="feather-minimize minimize fs-4" style="display: none;"></i>
                    </a>
                </div>
            </div>

            <div class="user-menu-container" style="position: relative;">
                <div class="user-icon bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
                     onclick="toggleUserMenu()" 
                     style="cursor:pointer; width: 40px; height: 40px;">
                    <i class="feather-user text-dark fs-5"></i>
                </div>

                <div id="userMenu" class="user-menu-popup" 
                     style="display:none; position:absolute; right:0; top:50px; 
                            background:#fff; border:1px solid rgba(0,0,0,0.05); border-radius:10px; 
                            min-width:180px; box-shadow:0 10px 30px rgba(0,0,0,0.1); z-index:1000; overflow:hidden;">
                    
                    <a href="{{ route('admin.password.change.form') }}" 
                       style="display:block; padding:12px 15px; text-decoration:none; color:#333; border-bottom:1px solid #f0f0f0; transition: background 0.2s;"
                       onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='#fff'">
                        <i class="feather-key me-2"></i> Change Password
                    </a>
                    
                    <button type="submit" form="logoutForm" 
                        style="border:none; background:none; width:100%; text-align:left; 
                               padding:12px 15px; cursor:pointer; color:#dc3545; transition: background 0.2s;"
                        onmouseover="this.style.background='#fff5f5'" onmouseout="this.style.background='none'">
                        <i class="feather-log-out me-2"></i> Logout
                    </button>
                </div>
            </div>

            <form id="logoutForm" action="{{ url('/logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </div>
</header>

<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();

    function toggleUserMenu() {
        let menu = document.getElementById("userMenu");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    document.addEventListener("click", function(event) {
        const container = document.querySelector(".user-menu-container");
        if (container && !container.contains(event.target)) {
            document.getElementById("userMenu").style.display = "none";
        }
    });
</script>