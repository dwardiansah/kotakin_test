<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
	<div class="sidebar-brand">
		<a href="{{ route('dashboard') }}" class="brand-link">
			<img
				src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}"
				alt="AdminLTE Logo"
				class="brand-image opacity-75 shadow"
			/>
			<span class="brand-text fw-light">TEST</span>
		</a>
	</div>
	<div class="sidebar-wrapper">
		<nav class="mt-2">
		<!--begin::Sidebar Menu-->
			<ul
				class="nav sidebar-menu flex-column"
				data-lte-toggle="treeview"
				role="navigation"
				aria-label="Main navigation"
				data-accordion="false"
				id="navigation"
			>
				<li class="nav-item">
				<a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
					<i class="nav-icon fas fa-desktop"></i>
					<p>Dashboard</p>
				</a>
				</li>
				<li class="nav-item">
					<a href="{{ route('project.index') }}" class="nav-link {{ request()->routeIs('project.*') ? 'active' : '' }}">
					<i class="nav-icon fas fa-list"></i>
					<p>Project</p>
					</a>
				</li>
				<li class="nav-item">
				<a href="{{ route('task.index') }}" class="nav-link {{ request()->routeIs('task.*') ? 'active' : '' }}">
					<i class="nav-icon fas fa-list"></i>
					<p>Task</p>
				</a>
				</li>
				@if(Auth::user()->role_id == 1)
					<li class="nav-header">MASTER DATA</li>
					<li class="nav-item">
						<a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
						<i class="nav-icon bi bi-box-arrow-in-right"></i>
						<p>User</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
						<i class="nav-icon bi bi-box-arrow-in-right"></i>
						<p>Role</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="{{ route('status.index') }}" class="nav-link {{ request()->routeIs('status.*') ? 'active' : '' }}">
						<i class="nav-icon bi bi-box-arrow-in-right"></i>
						<p>Status</p>
						</a>
					</li>
				@endif
			</ul>
		</nav>
	</div>
</aside>