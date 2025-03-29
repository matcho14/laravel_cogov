@extends('layouts.dash-master')

@section('content')


@section('content')
<div class="col-lg-12">
    <div class="card m-b-30">
        <div class="card-header">
            <div class="row align-items-center">
                <button type="button" class="btn btn-primary btn-sm add-btn" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                    إضافة مصدر جديد
                </button>


                {{-- add model --}}

                   <!-- Modal -->
   <div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addQuestionModalLabel">إضافة مصدر جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('dashboard.resources.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="ask_ar" class="form-label">عنوان المصدر بالعربية</label>
                        <input type="text" class="form-control" id="ask_ar" name="ask_ar" required>
                    </div>
                    <div class="mb-3">
                        <label for="ask_en" class="form-label">عنوان المصدر بالإنجليزية</label>
                        <input type="text" class="form-control" id="ask_en" name="ask_en" required>
                    </div>
                    <div class="mb-3">
                        <label for="answer_ar" class="form-label">محتوى المصدر بالعربية</label>
                        <textarea class="form-control" id="answer_ar" name="answer_ar" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="answer_en" class="form-label">محتوى المصدر بالإنجليزية</label>
                        <textarea class="form-control" id="answer_en" name="answer_en" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </form>
            </div>
        </div>
    </div>
</div>

                {{-- end add model --}}




                <div class="col-6">
                    <h5 class="card-title mb-0">resources control</h5>
                </div>

            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th>ID</th>

                            <th>عنوان سؤال عربى</th>
                            <th>عنوان سؤال بالانجليزية</th>
                            <th>الإجابة  بالعربية</th>
                            <th> الإجابة بالانجليزية</th>

                            <th>Actions</th>
                        </tr>
                    </thead>

                     <tbody>



                        @foreach ($resources as $resource)
                        <tr>
                            <td>{{ $resource->id }}</td>
                            <td>{{ $resource->ask_ar }}</td>
                            <td>{{ $resource->ask_en }}</td>
                            <td>{{ $resource->answer_ar }}</td>
                            <td>{{ $resource->answer_en }}</td>

                            <td>
                                <div class="button-list">
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editQuestionModal{{ $resource->id }}">
                                        تعديل
                                    </button>
                                    <form action="{{ route('dashboard.resources.destroy', $resource->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا السؤال؟')">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- edit  --}}
                           <!-- Modal -->
                           @foreach ($resources as $resource)
                           <!-- Modal for each question -->
                           <div class="modal fade" id="editQuestionModal{{ $resource->id }}" tabindex="-1" aria-labelledby="editQuestionModalLabel{{ $resource->id }}" aria-hidden="true">
                               <div class="modal-dialog">
                                   <div class="modal-content">
                                       <div class="modal-header">
                                           <h5 class="modal-title" id="editQuestionModalLabel{{ $resource->id }}">تعديل السؤال</h5>
                                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                       </div>
                                       <div class="modal-body">
                                           <form action="{{ route('dashboard.resources.update', $resource->id) }}" method="POST">
                                               @csrf
                                               @method('PUT')
                                               <div class="mb-3">
                                                   <label for="edit_ask_ar{{ $resource->id }}" class="form-label">عنوان السؤال بالعربية</label>
                                                   <input type="text" class="form-control" id="edit_ask_ar{{ $resource->id }}" name="ask_ar" value="{{ $resource->ask_ar }}" required>
                                               </div>
                                               <div class="mb-3">
                                                   <label for="edit_ask_en{{ $resource->id }}" class="form-label">عنوان السؤال بالإنجليزية</label>
                                                   <input type="text" class="form-control" id="edit_ask_en{{ $resource->id }}" name="ask_en" value="{{ $resource->ask_en }}" required>
                                               </div>
                                               <div class="mb-3">
                                                   <label for="edit_answer_ar{{ $resource->id }}" class="form-label">محتوى الإجابة بالعربية</label>
                                                   <textarea class="form-control" id="edit_answer_ar{{ $resource->id }}" name="answer_ar" rows="3" required>{{ $resource->answer_ar }}</textarea>
                                               </div>
                                               <div class="mb-3">
                                                   <label for="edit_answer_en{{ $resource->id }}" class="form-label">محتوى الإجابة بالإنجليزية</label>
                                                   <textarea class="form-control" id="edit_answer_en{{ $resource->id }}" name="answer_en" rows="3" required>{{ $resource->answer_en }}</textarea>
                                               </div>
                                               <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                                           </form>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           @endforeach
                        {{-- end edit  --}}


                    @endforeach



{{--
                       <tr>

                            <td>1</td>
                            <td class="">In Stock</td>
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
@endsection


