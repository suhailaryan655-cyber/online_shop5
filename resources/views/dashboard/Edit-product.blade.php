@extends('layouts.master')
@section('content')

<div class="tab-pane fade" id="productCategories" role="tabpanel" aria-labelledby="productCategories-tab" tabindex="0">
  <h3 class="mb-4 text-teal">اختيار وتعديل فئات المنتجات</h3>

  <ul class="nav nav-tabs mb-3" id="categoryTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="activeCategories-tab" data-bs-toggle="tab" data-bs-target="#activeCategories" type="button" role="tab" aria-controls="activeCategories" aria-selected="true">الفئات المفعلة</button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="inactiveCategories-tab" data-bs-toggle="tab" data-bs-target="#inactiveCategories" type="button" role="tab" aria-controls="inactiveCategories" aria-selected="false">الفئات غير المفعلة</button>
    </li>
  </ul>

  <div class="tab-content" id="categoryTabsContent">
    <div class="tab-pane fade show active" id="activeCategories" role="tabpanel" aria-labelledby="activeCategories-tab" tabindex="0">
      <table class="table table-striped">
        <thead class="bg-purple text-white">
          <tr>
            <th>اسم الفئة</th>
            <th>الوصف</th>
            <th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>إلكترونيات</td>
            <td>منتجات تكنولوجية مثل الهواتف والحواسيب</td>
            <td>
              <button class="btn btn-sm btn-purple" data-bs-toggle="modal" data-bs-target="#editCategoryModal1">تعديل</button>
              <button class="btn btn-sm btn-danger">حذف</button>
            </td>
          </tr>
          <tr>
            <td>ملابس</td>
            <td>ملابس رجالية ونسائية</td>
            <td>
              <button class="btn btn-sm btn-purple" data-bs-toggle="modal" data-bs-target="#editCategoryModal2">تعديل</button>
              <button class="btn btn-sm btn-danger">حذف</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="tab-pane fade" id="inactiveCategories" role="tabpanel" aria-labelledby="inactiveCategories-tab" tabindex="0">
      <table class="table table-striped">
        <thead class="bg-secondary text-white">
          <tr>
            <th>اسم الفئة</th>
            <th>الوصف</th>
            <th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>أدوات منزلية</td>
            <td>مستلزمات المطبخ والتنظيف</td>
            <td>
              <button class="btn btn-sm btn-success">تفعيل</button>
              <button class="btn btn-sm btn-danger">حذف</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="text-end mt-4">
    <button class="btn btn-blue" data-bs-toggle="modal" data-bs-target="#addCategoryModal">إضافة فئة جديدة</button>
  </div>
</div>

@endsection
