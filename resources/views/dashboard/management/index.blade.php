@extends('layouts.dash-master')


@section('content')
<div class="row">
    <!-- slider-->
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row align-items-center">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addManagerModal">
                        <i class="feather icon-plus"></i> إضافة مدير جديد
                    </button>

                    {{-- add model  --}}
                    <!-- Modal -->
                    <div class="modal fade" id="addManagerModal" tabindex="-1" role="dialog" aria-labelledby="addManagerModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addManagerModalLabel">إضافة مدير جديد</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="addManagerForm" action="{{ route('dashboard.management.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="name_ar">الاسم (العربية)</label>
                                            <input type="text" name="name_ar" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="name_en">الاسم (الإنجليزية)</label>
                                            <input type="text" name="name_en" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="job_title_ar">عنوان الوظيفة (العربية)</label>
                                            <input type="text" name="job_title_ar" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="job_title_en">عنوان الوظيفة (الإنجليزية)</label>
                                            <input type="text" name="job_title_en" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="image">الصورة</label>
                                            <input type="file" name="image" class="form-control" required>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                    <button type="submit" form="addManagerForm" class="btn btn-primary">حفظ</button>
                                </div>
                            </div>
                        </div>
                    </div>

        {{-- edit model --}}






                    <div class="col-6">
                        <h5 class="card-title mb-0">management control </h5>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>ID</th>

                                <th>الاسم بالعربية</th>
                                <th>الاسم بالانجليزيه</th>
                                <th>عنوان الوظيفة بالعربية</th>
                                <th>عنوان الوظيفة بالانجليزية</th>
                                <th>الصورة</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($managers as $manager)
                            <tr>

                                <td>{{ $manager->id }}</td>
                                <td>{{ $manager->name_ar }}</td>
                                <td>{{ $manager->name_en }}</td>
                                <td>{{ $manager->job_title_ar }}</td>
                                <td>{{ $manager->job_title_en }}</td>
                                <td><img src="{{ asset('images/' . $manager->image) }}" width="100"></td>

                                <td>
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editManagerModal{{ $manager->id }}">
                                        تعديل
                                    </button>
                                    <form action="{{ route('dashboard.management.destroy', $manager->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                </td>
                                {{-- {{ route('admin.sliders.destroy', $slider->id) }} --}}
                            </tr>


                            {{-- edit --}}



                                <!-- نافذة التعديل -->
                                <div class="modal fade" id="editManagerModal{{ $manager->id }}" tabindex="-1" role="dialog" aria-labelledby="editManagerModalLabel{{ $manager->id }}" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editManagerModalLabel{{ $manager->id }}">تعديل مدير</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="editManagerForm{{ $manager->id }}" action="{{ route('dashboard.management.update', $manager->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="form-group">
                                                        <label for="edit_name_ar">الاسم (العربية)</label>
                                                        <input type="text" name="name_ar" id="edit_name_ar" class="form-control" value="{{ $manager->name_ar }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_name_en">الاسم (الإنجليزية)</label>
                                                        <input type="text" name="name_en" id="edit_name_en" class="form-control" value="{{ $manager->name_en }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_job_title_ar">عنوان الوظيفة (العربية)</label>
                                                        <input type="text" name="job_title_ar" id="edit_job_title_ar" class="form-control" value="{{ $manager->job_title_ar }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_job_title_en">عنوان الوظيفة (الإنجليزية)</label>
                                                        <input type="text" name="job_title_en" id="edit_job_title_en" class="form-control" value="{{ $manager->job_title_en }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_image">الصورة</label>
                                                        <input type="file" name="image" id="edit_image" class="form-control">
                                                        <img src="{{ asset('images/' . $manager->image) }}" width="100" class="mt-2">
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                                <button type="submit" form="editManagerForm{{ $manager->id }}" class="btn btn-primary">حفظ التغييرات</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                                                @endforeach

                            {{-- <tr>
                                <th scope="row">#1</th>
                                <td>Apple MacBook Pro</td>
                                <td class="text-success">In Stock</td>
                                <td>Apple MacBook Pro</td>
                                <td>Apple MacBook Pro</td>
                                <td>$1,95,000</td>

                                <td>
                                    <div class="button-list">
                                        <a href="#" class="btn btn-success-rgba"><i class="feather icon-edit-2"></i></a>
                                        <a href="#" class="btn btn-danger-rgba"><i class="feather icon-trash"></i></a>
                                    </div>
                                </td>
                            </tr> --}}


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- End col -->







@endsection
