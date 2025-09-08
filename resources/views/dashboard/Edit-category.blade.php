
@extends('layouts.master')
@section('content')
<!-- نافذة تعديل الفئة 1 -->
<div class="modal fade" id="editCategoryModal1" tabindex="-1" aria-labelledby="editCategoryModalLabel1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">تعديل فئة: إلكترونيات</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label class="form-label">اسم الفئة</label>
            <input type="text" class="form-control" value="إلكترونيات">
          </div>
          <div class="mb-3">
            <label class="form-label">الوصف</label>
            <textarea class="form-control">منتجات تكنولوجية مثل الهواتف والحواسيب</textarea>
          </div>
          <button type="submit" class="btn btn-purple">حفظ التعديلات</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- نافذة تعديل الفئة 2 -->
<div class="modal fade" id="editCategoryModal2" tabindex="-1" aria-labelledby="editCategoryModalLabel2" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">تعديل فئة: ملابس</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label class="form-label">اسم الفئة</label>
            <input type="text" class="form-control" value="ملابس">
          </div>
          <div class="mb-3">
            <label class="form-label">الوصف</label>
            <textarea class="form-control">ملابس رجالية ونسائية</textarea>
          </div>
          <button type="submit" class="btn btn-purple">حفظ التعديلات</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
