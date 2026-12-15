@php
if (Auth('admin')->User()->dashboard_style == 'light') {
    $text = 'dark';
    $bg = 'light';
} else {
    $text = 'light';
    $bg = 'dark';
}
@endphp
@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel">
        <div class="content">
            <div class="page-inner">
                <x-danger-alert />
                <x-success-alert />
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Signals</h5>
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#createSignalModal"><i class="fa fa-plus"></i> Create Signal</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Price</th>
                                                <th>Percentage</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($signals as $signal)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $signal->name }}</td>
                                                    <td>{{ $settings->currency }}{{ $signal->price }}</td>
                                                    <td>{{ $signal->percentage }}%</td>
                                                    <td>
                                                        @if ($signal->status == 'active')
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-secondary" data-toggle="modal"
                                                            data-target="#editSignalModal" data-id="{{ $signal->id }}"
                                                            data-name="{{ $signal->name }}"
                                                            data-price="{{ $signal->price }}"
                                                            data-percentage="{{ $signal->percentage }}"
                                                            data-status="{{ $signal->status }}">Edit</button>
                                                        <a class="btn btn-sm btn-danger"
                                                            href="{{ route('delete.signal', ['id' => $signal->id]) }}"
                                                            onclick="return confirm('Delete this signal? Users subscribed to it will lose access.')">Delete</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6">No signals found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Create Signal Modal --}}
    <div id="createSignalModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Create Signal</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('create.signal') }}">
                        @csrf
                        <div class="form-group">
                            <h5>Name</h5>
                            <input type="text" name="name" class="form-control" placeholder="e.g Gold Signal"
                                required>
                        </div>
                        <div class="form-group">
                            <h5>Price</h5>
                            <input type="text" name="price" class="form-control" placeholder="e.g 250" required>
                        </div>
                        <div class="form-group">
                            <h5>Percentage</h5>
                            <input type="text" name="percentage" class="form-control" placeholder="e.g 20" required>
                        </div>
                        <div class="form-group">
                            <h5>Status</h5>
                            <select name="status" class="form-control" required>
                                <option value="inactive">Inactive</option>
                                <option value="active">Active</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary" value="Create Signal">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Signal Modal --}}
    <div id="editSignalModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Signal</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('update.signal') }}">
                        @csrf
                        <div class="form-group">
                            <h5>Name</h5>
                            <input type="text" name="name" id="edit_signal_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <h5>Price</h5>
                            <input type="text" name="price" id="edit_signal_price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <h5>Percentage</h5>
                            <input type="text" name="percentage" id="edit_signal_percentage" class="form-control"
                                required>
                        </div>
                        <div class="form-group">
                            <h5>Status</h5>
                            <select name="status" id="edit_signal_status" class="form-control" required>
                                <option value="inactive">Inactive</option>
                                <option value="active">Active</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="id" id="edit_signal_id" value="">
                            <input type="submit" class="btn btn-primary" value="Update Signal">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection

@section('scripts')
    @parent
    <script>
        // This must run after the layout's own jQuery/Bootstrap tags: the layout
        // loads jQuery twice (head and footer), and handlers bound to the first
        // copy never fire on the second copy's Bootstrap events.
        $(function() {
            $('#editSignalModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                $('#edit_signal_id').val(button.data('id'));
                $('#edit_signal_name').val(button.data('name'));
                $('#edit_signal_price').val(button.data('price'));
                $('#edit_signal_percentage').val(button.data('percentage'));
                $('#edit_signal_status').val(button.data('status'));
            });

            // A freshly opened modal should never show the previous row's values.
            $('#editSignalModal').on('hidden.bs.modal', function() {
                $(this).find('form')[0].reset();
            });
        });
    </script>
@endsection