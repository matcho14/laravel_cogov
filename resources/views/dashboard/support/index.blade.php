{{-- filepath: g:\D\gorgov\my_design_website_multilang\resources\views\dashboard\locations_head\index.blade.php --}}
@extends('layouts.dash-master')

@section('content')
<div class="row">
    <!-- Locations Head Control -->
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
            <div class="row align-items-center">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addLocationHeadModal">
                <i class="feather icon-plus"></i> إضافة عنوان جديد
                </button>

                {{-- Add Locations Head Modal --}}
                <div class="modal fade" id="addLocationHeadModal" tabindex="-1" role="dialog" aria-labelledby="addLocationHeadModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <form action="{{ route('dashboard.support.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="modal-header">
                        <h5 class="modal-title" id="addLocationHeadModalLabel">إضافة عنوان جديد</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        </div>
                        <div class="modal-body">
                        <div class="form-group">
                            <label for="title_ar">العنوان  بالعربية</label>
                            <input type="text" name="title_ar" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="title_en">العنوان بالإنجليزية</label>
                            <input type="text" name="title_en" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="description_ar">الوصف بالعربية</label>
                            <textarea name="description_ar" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="description_en">الوصف بالإنجليزية</label>
                            <textarea name="description_en" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="email_info_ar"> بيانات الايميل بالعربية</label>
                            <textarea name="email_info_ar" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="email_info_en"> بيانات الايميل بالانجليزية</label>
                            <textarea name="email_info_en" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">الصورة</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                        </div>
                        <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">حفظ</button>
                        </div>
                    </form>
                    </div>
                </div>
                </div>
            </div>
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                <thead>
                    <tr>
                    <th>ID</th>
                    <th>العنوان بالعربية</th>
                    <th>العنوان بالإنجليزية</th>
                    <th>الوصف بالعربية</th>
                    <th>الوصف بالإنجليزية</th>
                    <th> بيانات الايميل بالعربية</th>
                    <th> بيانات الايميل بالانجليزية</th>
                    <th>الصورة</th>
                    <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supportHeads as $supportHead)
                    <tr>
                    <td>{{ $supportHead->id }}</td>
                    <td>{{ $supportHead->title_ar }}</td>
                    <td>{{ $supportHead->title_en }}</td>
                    <td>{{ $supportHead->description_ar }}</td>
                    <td>{{ $supportHead->description_en }}</td>
                    <td>{{ $supportHead->email_info_ar }}</td>
                    <td>{{ $supportHead->email_info_en	 }}</td>
                    <td>
                        <img src="{{ asset('images/' . $supportHead->image) }}" alt="Image" width="50">
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editLocationHeadModal{{ $supportHead->id }}">
                            تعديل
                        </button>

                        <form action="{{ route('dashboard.support.destroy', $supportHead->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">حذف</button>
                        </form>
                    </td>
                    </tr>

                    {{-- Edit Locations Head Modal --}}
                    <div class="modal fade" id="editLocationHeadModal{{ $supportHead->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationHeadModalLabel{{ $supportHead->id }}" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{ route('dashboard.support.update', $supportHead->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editLocationHeadModalLabel{{ $supportHead->id }}">تعديل العنوان</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="title_ar">الاسم بالعربية</label>
                                            <input type="text" name="title_ar" class="form-control" value="{{ $supportHead->title_ar }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="title_en">الاسم بالإنجليزية</label>
                                            <input type="text" name="title_en" class="form-control" value="{{ $supportHead->title_en }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="description_ar">الوصف بالعربية</label>
                                            <textarea name="description_ar" class="form-control" required>{{ $supportHead->description_ar }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="description_en">الوصف بالإنجليزية</label>
                                            <textarea name="description_en" class="form-control" required>{{ $supportHead->description_en }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="email_info_ar">بيانات الايميل بالعربية</label>
                                            <textarea name="email_info_ar" class="form-control">{{ $supportHead->email_info_ar }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="email_info_en">بيانات الايميل بالإنجليزية</label>
                                            <textarea name="email_info_en" class="form-control">{{ $supportHead->email_info_en }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="image">الصورة</label>
                                            <input type="file" name="image" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>الصورة الحالية</label>
                                            <div>
                                                <img src="{{ asset('images/' . $supportHead->image) }}" alt="Current Image" width="100">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                        <button type="submit" class="btn btn-primary">حفظ</button>
                                    </div>
                                </form>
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
</div>
@endsection
