<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm px-4">
    <div class="container-fluid">
        
        <a class="navbar-brand fw-bold">
            <i class="bi bi-buildings"></i>
            WorkSphere
        </a>

        <form class="d-flex">
            <input
                class="form-control"
                type="search"
                placeholder="Search employees">
        </form>

        <div class="d-flex align-items-center gap-4">
            <i class="bi bi-bell fs-5"></i>
            <div>
                <i class="bi bi-person-circle fs-4"></i>
                <span>
                    {{ $userName }}
                </span>
            </div>
        </div>
        
    </div>
</nav>