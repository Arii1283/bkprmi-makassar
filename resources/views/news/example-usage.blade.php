@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>News Status Badge Examples</h2>
            
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Published News</h5>
                </div>
                <div class="card-body">
                    <h6>Title: Sample Published News</h6>
                    <p>Status: <x-status-badge status="published" /></p>
                    <p>Status with custom class: <x-status-badge status="published" class="fs-6" /></p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5>Draft News</h5>
                </div>
                <div class="card-body">
                    <h6>Title: Sample Draft News</h6>
                    <p>Status: <x-status-badge status="draft" /></p>
                    <p>Status with custom class: <x-status-badge status="draft" class="fs-6" /></p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5>Archived News</h5>
                </div>
                <div class="card-body">
                    <h6>Title: Sample Archived News</h6>
                    <p>Status: <x-status-badge status="archived" /></p>
                    <p>Status with custom class: <x-status-badge status="archived" class="fs-6" /></p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Using in News List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Author</th>
                                    <th>Published Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Breaking News Story</td>
                                    <td><x-status-badge status="published" /></td>
                                    <td>John Doe</td>
                                    <td>2024-01-15</td>
                                </tr>
                                <tr>
                                    <td>Draft Article</td>
                                    <td><x-status-badge status="draft" /></td>
                                    <td>Jane Smith</td>
                                    <td>-</td>
                                </tr>
                                <tr>
                                    <td>Old News</td>
                                    <td><x-status-badge status="archived" /></td>
                                    <td>Bob Johnson</td>
                                    <td>2023-12-01</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
