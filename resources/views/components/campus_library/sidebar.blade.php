<div class=" h-100 px-2 py-4 sidebar d-flex flex-column">
    <div class="w-100 d-flex justify-content-start mb-4">
        <a id="closeTab" class="bg-primary-light rounded-1 d-flex justify-content-center align-items-center text-decoration-none text-accent">
            <i class="fa-solid fa-xmark fs-6"></i>
        </a>
    </div>
    <div class="mb-2 px-2">
        <div class="text-bg fs-6 fw-semibold">Library Menu</div>
    </div>
    <div class="d-flex flex-column gap-2 w-100 h-100">
        <a href="{{ route('library-dashboard') }}" class="sidebar-link p-2 rounded-2 text-decoration-none text-accent d-flex align-items-center gap-2">
            <div class="bg-primary-light rounded-circle icon-wrapper d-flex justify-content-center align-items-center">
                <i class="fa-solid fa-home fs-caption"></i>
            </div>
            <div>
                <div class="text-link text-primary-light fs-caption fw-medium">Dashboard</div>
            </div>
        </a>
        <a href="{{ route('library-book') }}" class="sidebar-link p-2 rounded-2 text-decoration-none text-accent d-flex align-items-center gap-2">
            <div class="bg-primary-light rounded-circle icon-wrapper d-flex justify-content-center align-items-center">
                <i class="fa-solid fa-book fs-caption"></i>
            </div>
            <div>
                <div class="fs-caption fw-medium text-link text-primary-light">Book</div>
            </div>
        </a>
        <a href="{{ route('library-history') }}" class="sidebar-link p-2 rounded-2 text-decoration-none text-accent d-flex align-items-center gap-2">
            <div class="bg-primary-light rounded-circle icon-wrapper d-flex     justify-content-center align-items-center">
                <i class="fa-solid fa-clock-rotate-left fs-caption"></i>
            </div>
            <div>
                <div class="fs-caption fw-medium text-link text-primary-light">History</div>
            </div>
        </a>
    </div>
    <div class="">
        <a href="{{ route('login-lib') }}" class="sidebar-link p-2 rounded-2 text-decoration-none text-accent d-flex align-items-center gap-2">
            <div class="bg-primary-light rounded-circle icon-wrapper d-flex     justify-content-center align-items-center">
                <i class="fa-solid fa-right-from-bracket fs-caption"></i>
            </div>
            <div>
                <div class="fs-caption fw-medium text-link text-primary-light">Logout</div>
            </div>
        </a>
    </div>
</div>