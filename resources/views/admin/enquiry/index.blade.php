@extends('admin.layout.main')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="col-lg-12" style="margin-bottom: 11px;text-align: right;">
                        <a  href="{{ route('enqueryExport') }}" class="btn btn-primary">Export</a>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($enquiry && $enquiry->count())
                                @php $i=1; @endphp
                                @foreach($enquiry as $enq)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $enq->name }}</td>
                                    <td>{{ $enq->email }}</td>
                                    <td>{{ $enq->phone }}</td>
                                    <td>{{ $enq->message }}</td>
                                    <td>{{ date('d-m-Y', strtotime($enq->created_at)) }}</td>
                                    <td class="td-action">
                                        <form action="{{ route('enquiry.destroy', $enq->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center">No Data Available</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
