@extends('layouts.dash-master')

@section('content')
<div class="col-lg-12">
    <div class="card m-b-30">
        <div class="card-header">
            <div class="row align-items-center">
                <button type="button" class="btn btn-primary btn-sm add-btn" data-bs-toggle="modal" data-bs-target="#addParagraphModal">
                    إضافة فقرة
                </button>


                    {{-- add model  --}}
                    <!-- Modal -->
                    <div class="modal fade" id="addParagraphModal" tabindex="-1" aria-labelledby="addParagraphModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addParagraphModalLabel">إضافة فقرة جديدة</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('dashboard.LeadershipNews.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="title_ar" class="form-label">عنوان الفقرة بالعربية</label>
                                            <input type="text" class="form-control" id="title_ar" name="title_ar" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="title_en" class="form-label">عنوان الفقرة بالإنجليزية</label>
                                            <input type="text" class="form-control" id="title_en" name="title_en" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="content_ar" class="form-label">محتوى الفقرة بالعربية</label>
                                            <textarea class="form-control" id="content_ar" name="content_ar" rows="3" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="content_en" class="form-label">محتوى الفقرة بالإنجليزية</label>
                                            <textarea class="form-control" id="content_en" name="content_en" rows="3" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="image" class="form-label">تحميل الصورة</label>
                                            <input type="file" class="form-control" id="image" name="image" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                            <button type="submit" class="btn btn-primary">حفظ</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- end add model  --}}





                <div class="col-6">
                    <h5 class="card-title mb-0">leadership news control</h5>
                </div>

            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>ID</th>

                            <th>عنوان حقل عربى</th>
                            <th>عنوان حقل بالانجليزية</th>
                            <th>محتوى حقل بالعربية</th>
                            <th>محتوى حقل بالانجليزية</th>
                            <th>الصورة</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($news as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->title_ar }}</td>
                                <td>{{ $item->title_en }}</td>
                                <td>{{ $item->content_ar }}</td>
                                <td>{{ $item->content_en }}</td>
                                <td>
                                    <img src="{{ asset('images/' . $item->image) }}" alt="صورة الفقرة" style="max-width: 100px;">
                                </td>
                                <td>
                                    <div class="button-list">
                                        <button type="button" class="btn btn-success-rgba" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                            <i class="feather icon-edit-2"></i>
                                        </button>

                                        <form action="{{ route('dashboard.LeadershipNews.destroy', $item->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-rgba" onclick="return confirm('هل أنت متأكد من حذف هذه الفقرة؟')">
                                                <i class="feather icon-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- edit  --}}


                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel{{ $item->id }}">تعديل الفقرة</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('dashboard.LeadershipNews.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="mb-3">
                                                    <label for="title_ar{{ $item->id }}" class="form-label">عنوان الفقرة بالعربية</label>
                                                    <input type="text" class="form-control" id="title_ar{{ $item->id }}" name="title_ar" value="{{ $item->title_ar }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="title_en{{ $item->id }}" class="form-label">عنوان الفقرة بالإنجليزية</label>
                                                    <input type="text" class="form-control" id="title_en{{ $item->id }}" name="title_en" value="{{ $item->title_en }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="content_ar{{ $item->id }}" class="form-label">محتوى الفقرة بالعربية</label>
                                                    <textarea class="form-control" id="content_ar{{ $item->id }}" name="content_ar" rows="3" required>{{ $item->content_ar }}</textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="content_en{{ $item->id }}" class="form-label">محتوى الفقرة بالإنجليزية</label>
                                                    <textarea class="form-control" id="content_en{{ $item->id }}" name="content_en" rows="3" required>{{ $item->content_en }}</textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="image{{ $item->id }}" class="form-label">تحميل الصورة</label>
                                                    <input type="file" class="form-control" id="image{{ $item->id }}" name="image">
                                                    <img src="{{ asset($item->image) }}" alt="صورة الفقرة" style="max-width: 100px; margin-top: 10px;">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- end edit  --}}


                        @endforeach
                    </tbody>
                    {{-- <tbody>






                       <tr>

                            <td>1</td>
                            <td class="">In Stock</td>
                            <td>Apple MacBook Pro</td>
                            <td>Apple MacBook Pro</td>
                            <td>$1,95,000</td>
                            <td>$1,95,000</td>

                            <td>
                                <div class="button-list">
                                    <a href="#" class="btn btn-success-rgba"><i class="feather icon-edit-2"></i></a>
                                    <a href="#" class="btn btn-danger-rgba"><i class="feather icon-trash"></i></a>
                                </div>
                            </td>
                        </tr>


                    </tbody> --}}
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
