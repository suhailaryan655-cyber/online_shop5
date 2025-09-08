 @extends('layouts.master')
@section('content')

 <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab" tabindex="0">
      <h3 class="mb-4 text-purple">إدارة الحساب (تعديل البيانات)</h3>
      <form>
        <div class="mb-3">
          <label for="accName" class="form-label">الاسم الكامل</label>
          <input type="text" class="form-control" id="accName" placeholder="أدخل الاسم الكامل" />
        </div>
        <div class="mb-3">
          <label for="accEmail" class="form-label">البريد الإلكتروني</label>
          <input type="email" class="form-control" id="accEmail" placeholder="أدخل البريد الإلكتروني" />
        </div>
        <div class="mb-3">
          <label for="accPhone" class="form-label">رقم الهاتف</label>
          <input type="tel" class="form-control" id="accPhone" placeholder="أدخل رقم الهاتف" />
        </div>
        <button type="submit" class="btn btn-purple">حفظ التعديلات</button>
      </form>
    </div>

@endsection
