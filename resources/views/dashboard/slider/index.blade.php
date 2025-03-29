@extends('layouts.dash-master')


@section('content')
<div class="row">
    <!-- slider-->
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row align-items-center">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addSliderModal">
                        <i class="feather icon-plus"></i> إضافة سلايدر
                    </button>

                    {{-- add model  --}}
                    <!-- Modal -->
                    <div class="modal fade" id="addSliderModal" tabindex="-1" role="dialog" aria-labelledby="addSliderModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addSliderModalLabel">إضافة سلايدر جديد</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="addSliderForm" action="{{ route('dashboard.slider.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="title_ar">العنوان (العربية)</label>
                                            <input type="text" name="title_ar" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="title_en">العنوان (الإنجليزية)</label>
                                            <input type="text" name="title_en" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="description_ar">الوصف (العربية)</label>
                                            <textarea name="description_ar" class="form-control"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="description_en">الوصف (الإنجليزية)</label>
                                            <textarea name="description_en" class="form-control"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="image">الصورة</label>
                                            <input type="file" name="image" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="is_active">نشط</label>
                                            <input type="checkbox" name="is_active" value="1">
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                    <button type="submit" form="addSliderForm" class="btn btn-primary">حفظ</button>
                                </div>
                            </div>
                        </div>
                    </div>


        {{-- edit model --}}






                    <div class="col-6">
                        <h5 class="card-title mb-0">slider control</h5>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>ID</th>

                                <th>عنوان سلايدر عربى</th>
                                <th>عنوان سلايدر بالانجليزية</th>
                                <th>محتوى سلايدر بالعربية</th>
                                <th>محتوى سلايدر بالانجليزية</th>
                                <th>الصورة</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sliders as $slider)
                            <tr>

                                <td>{{ $slider->id }}</td>
                                <td>{{ $slider->title_ar }}</td>
                                <td>{{ $slider->title_en }}</td>
                                <td>{{ $slider->description_ar }}</td>
                                <td>{{ $slider->description_en }}</td>
                                <td><img src="{{ asset('images/sliders/' . $slider->image) }}" width="100"></td>

                                <td>
                                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#editSliderModal{{ $slider->id }}">
                                        تعديل
                                    </button>
                                    <form action="{{ route('dashboard.slider.destroy', $slider->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                </td>
                                {{-- {{ route('admin.sliders.destroy', $slider->id) }} --}}
                            </tr>


                            {{-- edit --}}



                                <!-- نافذة التعديل -->
                                    <div class="modal fade" id="editSliderModal{{ $slider->id }}" tabindex="-1" role="dialog" aria-labelledby="editSliderModalLabel{{ $slider->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editSliderModalLabel{{ $slider->id }}">تعديل سلايدر</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="editSliderForm{{ $slider->id }}" action="{{ route('dashboard.slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="form-group">
                                                            <label for="edit_title_ar">العنوان (العربية)</label>
                                                            <input type="text" name="title_ar" id="edit_title_ar" class="form-control" value="{{ $slider->title_ar }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="edit_title_en">العنوان (الإنجليزية)</label>
                                                            <input type="text" name="title_en" id="edit_title_en" class="form-control" value="{{ $slider->title_en }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="edit_description_ar">الوصف (العربية)</label>
                                                            <textarea name="description_ar" id="edit_description_ar" class="form-control">{{ $slider->description_ar }}</textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="edit_description_en">الوصف (الإنجليزية)</label>
                                                            <textarea name="description_en" id="edit_description_en" class="form-control">{{ $slider->description_en }}</textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="edit_image">الصورة</label>
                                                            <input type="file" name="image" id="edit_image" class="form-control">
                                                            <img src="{{ asset('images/sliders/' . $slider->image) }}" width="100" class="mt-2">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="edit_is_active">نشط</label>
                                                            <input type="checkbox" name="is_active" id="edit_is_active" value="1" {{ $slider->is_active ? 'checked' : '' }}>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                                    <button type="submit" form="editSliderForm{{ $slider->id }}" class="btn btn-primary">حفظ التغييرات</button>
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
