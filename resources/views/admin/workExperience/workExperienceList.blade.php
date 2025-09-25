
@extends('layouts.adminNavbar')

@section('title', 'Work Experience')


@section('content')
<div class="container mt-4">
	<div class="mb-3 d-flex justify-content-end">
		<button type="button" class="btn btn-primary btn-active-primary text-white fs-5">Add Work Experience</button>
	</div>
	<div class="table-responsive">
		<table class="table table-rounded table-striped border gy-7 gs-7">
			<thead>
				<tr class="fw-semibold fs-5 text-gray-800 border-bottom border-gray-200">
					<th>COMPANY NAME</th>
					<th>POSITION</th>
					<th>LOCATION</th>
					<th>DURATION</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>Vista Kencana Sdn Bhd</td>
					<td>Software Developer</td>
					<td>Kuala Lumpur, Malaysia</td>
					<td>April 2024 - Present</td>
					<td>
						<i class="bi bi-pencil-fill" style="font-size: 1.5rem;"></i>
						<i class="bi bi-trash3" style="font-size: 1.5rem;"></i>
					</td>
				</tr>
				<tr>
					<td>Jom System Sdn Bhd</td>
					<td>Software Developer</td>
					<td>Kuala Lumpur, Malaysia</td>
					<td>July 2024 - September 2024</td>
					<td>
						<i class="bi bi-pencil-fill" style="font-size: 1.5rem;"></i>
						<i class="bi bi-trash3" style="font-size: 1.5rem;"></i>
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
@endsection