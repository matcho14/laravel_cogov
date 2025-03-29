@extends('layouts.dash-master')


@section('content')
<div class="row">
    <!-- slider-->
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row align-items-center">
                    <<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addTrainingModal">
                        <i class="feather icon-plus"></i> إضافة تمرين جديد
                    </button>


                    {{-- add model  --}}
                    <!-- Modal -->
                    <div class="modal fade" id="addTrainingModal" tabindex="-1" role="dialog" aria-labelledby="addTrainingModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addTrainingModalLabel">إضافة تمرين جديد</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="addTrainingForm" action="{{ route('dashboard.training.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="title_ar">عنوان التمرين (العربية)</label>
                                            <input type="text" name="title_ar" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="title_en">عنوان التمرين (الإنجليزية)</label>
                                            <input type="text" name="title_en" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="description_ar">وصف التمرين (العربية)</label>
                                            <textarea name="description_ar" class="form-control" rows="4" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="description_en">وصف التمرين (الإنجليزية)</label>
                                            <textarea name="description_en" class="form-control" rows="4" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="image">الصورة</label>
                                            <input type="file" name="image" class="form-control" required>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                    <button type="submit" form="addTrainingForm" class="btn btn-primary">حفظ</button>
                                </div>
                            </div>
                        </div>
                    </div>
        {{-- edit model --}}






                    <div class="col-6">
                        <h5 class="card-title mb-0">training control</h5>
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
                                <th>العنوان بالانجليزيه</th>
                                <th> الوصف بالعربية</th>
                                <th> الوصف بالانجليزية</th>
                                <th>الصورة</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trainings as $training)
                            <tr>

                                <td>{{ $training->id }}</td>
                                <td>{{ $training->title_ar }}</td>
                                <td>{{ $training->title_en }}</td>
                                <td>{{ $training->description_ar }}</td>
                                <td>{{ $training->description_en }}</td>
                                <td><img src="{{ asset('images/' . $training->image) }}" width="100"></td>

                                <td>
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editTrainingModal{{ $training->id }}">
                                        تعديل
                                    </button>

                                    <form action="{{ route('dashboard.training.destroy', $training->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                </td>
                                {{-- {{ route('admin.sliders.destroy', $slider->id) }} --}}
                            </tr>


                            {{-- edit --}}



                                <!-- نافذة التعديل -->
                                <div class="modal fade" id="editTrainingModal{{ $training->id }}" tabindex="-1" role="dialog" aria-labelledby="editTrainingModalLabel{{ $training->id }}" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editTrainingModalLabel{{ $training->id }}">تعديل تمرين</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="editTrainingForm{{ $training->id }}" action="{{ route('dashboard.training.update', $training->id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="form-group">
                                                        <label for="edit_title_ar_{{ $training->id }}">عنوان التمرين (العربية)</label>
                                                        <input type="text" name="title_ar" id="edit_title_ar_{{ $training->id }}" class="form-control" value="{{ $training->title_ar }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_title_en_{{ $training->id }}">عنوان التمرين (الإنجليزية)</label>
                                                        <input type="text" name="title_en" id="edit_title_en_{{ $training->id }}" class="form-control" value="{{ $training->title_en }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_description_ar_{{ $training->id }}">وصف التمرين (العربية)</label>
                                                        <textarea name="description_ar" id="edit_description_ar_{{ $training->id }}" class="form-control" rows="4" required>{{ $training->description_ar }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_description_en_{{ $training->id }}">وصف التمرين (الإنجليزية)</label>
                                                        <textarea name="description_en" id="edit_description_en_{{ $training->id }}" class="form-control" rows="4" required>{{ $training->description_en }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="edit_image">الصورة</label>
                                                        <input type="file" name="image" id="edit_image" class="form-control">
                                                        <img src="{{ asset('images/' . $training->image) }}" width="100" class="mt-2">
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                                <button type="submit" form="editTrainingForm{{ $training->id }}" class="btn btn-primary">حفظ التغييرات</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>                         @endforeach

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
