@extends('layouts.dash-master')

@section('content')
<div class="col-lg-12">
    <div class="card m-b-30">
        <div class="card-header">
            <div class="row align-items-center">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addLinkModal">
                    <i class="feather icon-plus"></i> إضافة رابط
                </button>

                <!-- نافذة إضافة رابط -->
                <div class="modal fade" id="addLinkModal" tabindex="-1" role="dialog" aria-labelledby="addLinkModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addLinkModalLabel">إضافة رابط جديد</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="addLinkForm" action="{{ route('dashboard.quick_links.store') }}" method="POST">
                                    @csrf
                                    @method('POST')
                                    <div class="form-group">
                                        <label for="title_ar">العنوان (العربية)</label>
                                        <input type="text" name="title_ar" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="title_en">العنوان (الإنجليزية)</label>
                                        <input type="text" name="title_en" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="url">الرابط</label>
                                        <input type="url" name="url" class="form-control" required>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                <button type="submit" form="addLinkForm" class="btn btn-primary">حفظ</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <h5 class="card-title mb-0">links control</h5>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>عنوان الرابط بالعربية</th>
                            <th>عنوان الرابط بالانجليزية</th>
                            <th>الرابط</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quickLinks as $link)
                        <tr>
                            <td>{{ $link->id }}</td>
                            <td>{{ $link->title_ar }}</td>
                            <td>{{ $link->title_en }}</td>
                            <td>{{ $link->url }}</td>
                            <td>
                                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#editLinkModal{{ $link->id }}">
                                    تعديل
                                </button>
                                <form action="{{ route('dashboard.quick_links.destroy', $link->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">حذف</button>
                                </form>
                            </td>
                        </tr>

                        <!-- نافذة تعديل لكل رابط -->
                        <div class="modal fade" id="editLinkModal{{ $link->id }}" tabindex="-1" role="dialog" aria-labelledby="editLinkModalLabel{{ $link->id }}" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editLinkModalLabel{{ $link->id }}">تعديل الرابط</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="editLinkForm{{ $link->id }}" action="{{ route('dashboard.quick_links.update', $link->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="form-group">
                                                <label for="edit_title_ar{{ $link->id }}">العنوان (العربية)</label>
                                                <input type="text" name="title_ar" id="edit_title_ar{{ $link->id }}" class="form-control" value="{{ $link->title_ar }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="edit_title_en{{ $link->id }}">العنوان (الإنجليزية)</label>
                                                <input type="text" name="title_en" id="edit_title_en{{ $link->id }}" class="form-control" value="{{ $link->title_en }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="edit_url{{ $link->id }}">الرابط</label>
                                                <input type="url" name="url" id="edit_url{{ $link->id }}" class="form-control" value="{{ $link->url }}" required>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                        <button type="submit" form="editLinkForm{{ $link->id }}" class="btn btn-primary">حفظ التغييرات</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
