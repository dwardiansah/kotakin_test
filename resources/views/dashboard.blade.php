@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row">
		<div class="col-lg-4 col-sm-12">
		<div class="small-box text-bg-primary">
				<div class="inner">
				<h3>{{ $totalProjects }}</h3>
				<p>Projects</p>
				</div>
				<svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<path clip-rule="evenodd" fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 018.25-8.25.75.75 0 01.75.75v6.75H18a.75.75 0 01.75.75 8.25 8.25 0 01-16.5 0z"></path>
					<path clip-rule="evenodd" fill-rule="evenodd" d="M12.75 3a.75.75 0 01.75-.75 8.25 8.25 0 018.25 8.25.75.75 0 01-.75.75h-7.5a.75.75 0 01-.75-.75V3z"></path>
				</svg>
				<a
				href="{{ route('project.index') }}"
				class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
				>
				More info <i class="bi bi-link-45deg"></i>
				</a>
		</div>
		</div>
		<div class="col-lg-4 col-sm-12">
		<div class="small-box text-bg-success">
				<div class="inner">
				<h3>{{ $totalDoneProjects  }}</h3>
				<p>Projects Done</p>
				</div>
				<svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
					<path d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"></path>
				</svg>
				<a
				href="{{ route('project.index') }}"
				class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
				>
				More info <i class="bi bi-link-45deg"></i>
				</a>
		</div>
		</div>
		<div class="col-lg-4 col-sm-12">
		
		</div>
</div>
<div class="row">
		<div class="col-lg-12">
		<div class="card mb-4">
				<div class="card-header"><h3 class="card-title">Project By Status</h3></div>
				<div class="card-body"><div id="dashboard-chart"></div></div>
		</div>
		</div>
</div>
</div>
			
@endsection

@section('scriptsjs')
<script>
		// NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
		// IT'S ALL JUST JUNK FOR DEMO
		// ++++++++++++++++++++++++++++++++++++++++++

		const projectsByStatusOptions = {
			series: [{
						name: 'Project Total',
						data: {!! json_encode($projectsByStatus->pluck('projects_count')) !!}
				}],
				chart: {
						type: 'bar',
						height: 300,
						toolbar: { show: false },
				},
				colors: ['#0d6efd', '#ffc107', '#dc3545', '#198754', '#6c757d'],
				plotOptions: {
						bar: {
								distributed: true, // ✅ penting untuk variasi warna per bar
								columnWidth: '50%'
						}
				},
				dataLabels: {
						enabled: true,
				},
				stroke: {
						curve: 'smooth',
				},
				xaxis: {
						categories: {!! json_encode($projectsByStatus->pluck('name')) !!},
				},
				tooltip: {
						y: {
								formatter: function (val) {
										return `${val} project`;
								}
						}
				},
		};

		const statusProjectChart = new ApexCharts(
			document.querySelector('#dashboard-chart'),
			projectsByStatusOptions,
		);
		statusProjectChart.render();
	</script>
	@endsection
