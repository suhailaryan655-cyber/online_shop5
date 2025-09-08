@extends('layouts.master')
@section('content')
 <div class="tab-pane fade" id="createUser" role="tabpanel" aria-labelledby="createUser-tab" tabindex="0">
      <h3 class="mb-4 text-blue">إنشاء حساب مستخدم عادي</h3>
      <form>
        <div class="mb-3">
          <label for="newUserName" class="form-label">اسم المستخدم</label>
          <input type="text" class="form-control" id="newUserName" placeholder="أدخل اسم المستخدم" />
        </div>
        <div class="mb-3">
          <label for="newUserEmail" class="form-label">البريد الإلكتروني</label>
          <input type="email" class="form-control" id="newUserEmail" placeholder="أدخل البريد الإلكتروني" />
        </div>
        <div class="mb-3">
          <label for="newUserPassword" class="form-label">كلمة المرور</label>
          <input type="password" class="form-control" id="newUserPassword" placeholder="أدخل كلمة المرور" />
        </div>
        <button type="submit" class="btn btn-blue">إنشاء الحساب</button>
      </form>
    </div>

@endsection
