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
                <i class="feather icon-plus"></i> إضافة فقرة جديد
                </button>

                {{-- Add Locations Head Modal --}}
                <div class="modal fade" id="addLocationHeadModal" tabindex="-1" role="dialog" aria-labelledby="addLocationHeadModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <form action="{{ route('dashboard.introductionbody.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                            <h5 class="modal-title" id="addLocationHeadModalLabel">إضافة عنوان جديد</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            </div>
                            <div class="modal-body">
                            <div class="form-group">
                                <label for="p_head_ar">عنوان الفقرة   بالعربية</label>
                                <input type="text" name="p_head_ar" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="p_head_en"> عنوان الفقرة بالإنجليزية</label>
                                <input type="text" name="p_head_en" class="form-control" required>                            </div>
                            <div class="form-group">
                                <label for="p_body_ar">محتوى الفرة  بالعربية</label>
                                <textarea name="p_body_ar" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="p_body_en">محتوى الفقرة بالإنجليزية</label>
                                <textarea name="p_body_en" class="form-control"></textarea>
                            </div>

                            </div>
                            <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div>
                {{-- end  Locations Head Modal --}}

            </div>
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                <thead>
                    <tr>
                    <th>ID</th>
                    <th> عنوان الفقرة بالعربية</th>
                    <th>عنوان الفقرة بالإنجليزية</th>
                    <th>محتوى الفقرة بالعربية</th>
                    <th>محتوى الفقرة بالإنجليزية</th>


                    <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($introductionbodies as $introductionbodie)
                    <tr>
                    <td>{{ $introductionbodie->id }}</td>
                    <td>{{ $introductionbodie->p_head_ar }}</td>
                    <td>{{ $introductionbodie->p_head_en }}</td>
                    <td>{{ $introductionbodie->p_body_ar }}</td>
                    <td>{{ $introductionbodie->p_body_en }}</td>


                    <td>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editLocationBodyModal{{ $introductionbodie->id }}">
                            تعديل
                        </button>

                        <form action="{{ route('dashboard.introductionbody.destroy', $introductionbodie->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">حذف</button>
                        </form>
                    </td>
                    </tr>

                    {{-- Edit Locations Head Modal --}}
                    <div class="modal fade" id="editLocationBodyModal{{ $introductionbodie->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationBodyModalLabel{{ $introductionbodie->id }}" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{ route('dashboard.introductionbody.update', $introductionbodie->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editLocationBodyModalLabel{{ $introductionbodie->id }}">تعديل بيانات المكتب</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="p_head_ar"> عنوان الفقرة بالعربية</label>
                                            <input type="text" name="p_head_ar" class="form-control" value="{{ $introductionbodie->p_head_ar }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="p_head_en">عنوان الفقرة  بالإنجليزية</label>
                                            <input type="text" name="p_head_en" class="form-control" value="{{ $introductionbodie->p_head_en }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="p_body_ar">محتوى الفقرة بالعربية</label>
                                            <textarea name="p_body_ar" class="form-control" required>{{ $introductionbodie->p_body_ar }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="p_body_en">محتوى الفقرة بالإنجليزية</label>
                                            <textarea name="p_body_en" class="form-control" required>{{ $introductionbodie->p_body_en }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إغلاق</button>
                                        <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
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
