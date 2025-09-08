@extends('layouts.master')
@section('content')
<!-- نافذة إضافة فئة -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">إضافة فئة جديدة</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label class="form-label">اسم الفئة</label>
            <input type="text" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">الوصف</label>
            <textarea class="form-control"></textarea>
          </div>
          <button type="submit" class="btn btn-blue">إضافة</button>
        </form>
      </div>
    </div>
  </div>
</div>
</div>
@endsection
