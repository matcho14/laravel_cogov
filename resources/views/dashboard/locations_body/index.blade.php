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
                        <form action="{{ route('dashboard.locations_body.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                            <h5 class="modal-title" id="addLocationHeadModalLabel">إضافة عنوان جديد</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            </div>
                            <div class="modal-body">
                            <div class="form-group">
                                <label for="office_name_ar">اسم المكتب  بالعربية</label>
                                <input type="text" name="office_name_ar" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="office_name_en">اسم المكتب بالإنجليزية</label>
                                <input type="text" name="office_name_en" class="form-control" required>                            </div>
                            <div class="form-group">
                                <label for="address_ar">العنوان بالعربية</label>
                                <textarea name="address_ar" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="address_en">العنوان بالإنجليزية</label>
                                <textarea name="address_en" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="phone"> التليفون</label>
                                <textarea name="phone" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="email">الإيميل</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="example@domain.com" required>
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
                    <th> الاسم بالعربية</th>
                    <th>الاسم بالإنجليزية</th>
                    <th>العنوان بالعربية</th>
                    <th>العنوان بالإنجليزية</th>
                    <th>التليفون</th>
                    <th>الايميل</th>

                    <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($locationsbodies as $locationsbodie)
                    <tr>
                    <td>{{ $locationsbodie->id }}</td>
                    <td>{{ $locationsbodie->office_name_ar }}</td>
                    <td>{{ $locationsbodie->office_name_en }}</td>
                    <td>{{ $locationsbodie->address_ar }}</td>
                    <td>{{ $locationsbodie->address_en }}</td>
                    <td>{{ $locationsbodie->phone }}</td>
                    <td>{{ $locationsbodie->email }}</td>

                    <td>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editLocationBodyModal{{ $locationsbodie->id }}">
                            تعديل
                        </button>

                        <form action="{{ route('dashboard.locations_body.destroy', $locationsbodie->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">حذف</button>
                        </form>
                    </td>
                    </tr>

                    {{-- Edit Locations Head Modal --}}
                    <div class="modal fade" id="editLocationBodyModal{{ $locationsbodie->id }}" tabindex="-1" role="dialog" aria-labelledby="editLocationBodyModalLabel{{ $locationsbodie->id }}" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{ route('dashboard.locations_body.update', $locationsbodie->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editLocationBodyModalLabel{{ $locationsbodie->id }}">تعديل بيانات المكتب</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="office_name_ar">اسم المكتب بالعربية</label>
                                            <input type="text" name="office_name_ar" class="form-control" value="{{ $locationsbodie->office_name_ar }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="office_name_en">اسم المكتب بالإنجليزية</label>
                                            <input type="text" name="office_name_en" class="form-control" value="{{ $locationsbodie->office_name_en }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="address_ar">العنوان بالعربية</label>
                                            <textarea name="address_ar" class="form-control" required>{{ $locationsbodie->address_ar }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="address_en">العنوان بالإنجليزية</label>
                                            <textarea name="address_en" class="form-control" required>{{ $locationsbodie->address_en }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="phone">التليفون</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $locationsbodie->phone }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="email">الإيميل</label>
                                            <input type="email" name="email" class="form-control" value="{{ $locationsbodie->email }}" required>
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
