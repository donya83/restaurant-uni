@extends('layout.admin_master')

@section('title')
    <title>پنل مدیریت منوی رستوران | لوکس</title>
@endsection

@section('content')

    <!-- محتویات اصلی -->
    <div class="main-content">

        <!-- کارت‌های آماری -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">تعداد کل آیتم‌ها</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-hamburger"></i>
                    </div>
                </div>
                <div class="stat-card-value">۴۲</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-up"></i>
                    +۱۲% نسبت به ماه قبل
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">آیتم‌های فعال</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-card-value">۳۸</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-up"></i>
                    +۵% نسبت به ماه قبل
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">پرفروش‌ترین</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                </div>
                <div class="stat-card-value">استیک ویژه</div>
                <div class="stat-card-change negative">
                    <i class="fas fa-arrow-down"></i>
                    -۳% نسبت به ماه قبل
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-header">
                    <span class="stat-card-title">درآمد ماهانه</span>
                    <div class="stat-card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="stat-card-value">۱۲۵,۰۰۰,۰۰۰ تومان</div>
                <div class="stat-card-change">
                    <i class="fas fa-arrow-up"></i>
                    +۲۳% نسبت به ماه قبل
                </div>
            </div>
        </div>

        <!-- بخش لیست منو -->
        <div class="content-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-list-ul"></i>
                    لیست منو
                </h3>
                <div class="section-actions">
                    <button class="shine" id="add-item-btn">
                        <i class="fas fa-plus"></i>
                        افزودن آیتم جدید
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th>تصویر</th>
                            <th>نام آیتم</th>
                            <th>قیمت</th>
                            <th>دسته‌بندی</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <img src="{{ $product->image_url ?? '/assets/img/default.png' }}"
                                        alt="{{ $product->title }}" class="menu-item-img"
                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                </td>
                                <td>
                                    <div class="menu-item">
                                        <div>
                                            <div class="menu-item-name">{{ $product->title }}</div>
                                            <span class="menu-item-category">{{ $product->get_category->title ?? '---' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="price">{{ number_format($product->price) }} تومان</td>
                                <td>{{ $product->get_category->title ?? '---' }}</td>
                                <td>
                                    <span class="status {{ $product->status ? 'available' : 'unavailable' }}">
                                        {{ $product->status ? 'موجود' : 'ناموجود' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="action-btn edit-btn" onclick="editProduct({{ $product->id }})"
                                            title="ویرایش">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn delete-btn" onclick="deleteProduct({{ $product->id }})"
                                            title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>


            </div>
        </div>

        <!-- فرم افزودن آیتم جدید (مخفی شده) -->
        <div class="content-section" id="add-item-form" style="display: none;">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-plus-circle"></i>
                    افزودن آیتم جدید به منو
                </h3>
            </div>

            <form class="add-item-form">
                <div class="form-group">
                    <label for="item-name">نام آیتم</label>
                    <input type="text" id="item-name" class="form-control" placeholder="مثال: سالاد سزار ویژه">
                </div>

                <div class="form-group">
                    <label for="item-price">قیمت (تومان)</label>
                    <input type="number" id="item-price" class="form-control" placeholder="مثال: 85000">
                </div>

                <div class="form-group">
                    <label for="item-category">دسته‌بندی</label>
                    <select id="item-category" class="form-control">
                        <option value="">-- انتخاب کنید --</option>
                        <option value="پیش غذا">پیش غذا</option>
                        <option value="غذای اصلی">غذای اصلی</option>
                        <option value="دسر">دسر</option>
                        <option value="نوشیدنی">نوشیدنی</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="item-status">وضعیت</label>
                    <select id="item-status" class="form-control">
                        <option value="موجود">موجود</option>
                        <option value="ناموجود">ناموجود</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="item-image">تصویر آیتم</label>
                    <input type="file" id="item-image" class="form-control">
                </div>

                <div class="form-group">
                    <label for="item-description">توضیحات</label>
                    <textarea id="item-description" class="form-control" rows="3"
                        placeholder="توضیحات درباره این آیتم..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="button" class="submit-btn shine">
                        <i class="fas fa-save"></i>
                        ذخیره آیتم
                    </button>
                </div>
            </form>
        </div>
    </div>






@endsection

@section('scripts')

    <script>

    </script>

@endsection