@php
    use App\Models\Branch;

    $currentUser = Auth::user();
    $firstN = $currentUser->userInfo->first_name ?? $currentUser->name ?? 'Admin';
    $lastN = $currentUser->userInfo->last_name ?? '';
    $initials = strtoupper(substr($firstN, 0, 1) . ($lastN ? substr($lastN, 0, 1) : (strlen($firstN) > 1 ? substr($firstN, 1, 1) : '')));
    if (empty($initials)) {
        $initials = 'AD';
    }
    $roleTitle = session('role_name') ?? ($currentUser->roles->first()->name ?? 'Administrator');

    $branches = Branch::where('is_deleted', 'no')->get();
    $currentStoreId = request()->route('store') ?? session('store_id') ?? ($currentUser->warehouse_id ?? null);
    $currentStore = $branches->firstWhere('id', $currentStoreId);
    $currentStoreName = $currentStore ? $currentStore->name : ($branches->first()->name ?? 'Main Warehouse');

    $getNotification = getNotificationsByNotifyTo(Auth::id(), null, 10);
    $getCount = collect($getNotification)->where('status', 'unread')->count();
    $getTotalCount = count($getNotification);

    $userRoleId = $currentUser->role_id ?? 1;
    $isAdmin = ($userRoleId == 1 || $currentUser->hasRole('admin'));

    $activeDateLabel = request('date_label', 'This Month');
    $startDateVal = request('start_date', now()->startOfMonth()->format('Y-m-d'));
    $endDateVal = request('end_date', now()->format('Y-m-d'));
@endphp

<!-- Bootstrap Icons & LiquorHub Header CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/liquorhub-header.css') }}">

<header class="lh-header">
  <!-- Header top row: Brand and account actions -->
  <div class="lh-top">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="header-logo" aria-label="LiquorHub Dashboard">
      <img src="{{ asset('assets/images/logo_ic.png') }}" alt="LiquorHub logo" class="logo-ic" />
      <span class="brand-text-wrap">
        <span class="logo-title">
          <span class="brand-liquor">Liquor</span><span class="hub_ic">Hub</span>
        </span>
        <span class="brand-tag">
          <span class="brand-tag-line"></span>
          ERP System
        </span>
      </span>
    </a>

    <!-- Quick Actions -->
    <div class="lh-actions">

      <!-- Store / Warehouse Selector -->
      <div class="lh-store-wrap" id="lhStoreWrap" style="line-height: normal;">
        <div class="lh-store" id="lhStoreBtn" title="Switch store or branch">
          <i class="bi bi-shop"></i>
          <div class="lh-box-text">
            <small>Current store</small>
            <b>{{ $currentStoreName }}</b>
          </div>
          <i class="bi bi-chevron-expand lh-chevron-muted"></i>
        </div>
        <div class="lh-dropdown" id="lhStoreDropdown">
          <div class="lh-dropdown-header">Switch Store / Branch</div>
          @foreach ($branches as $branchItem)
            <a href="{{ route('dashboard.store', ['store' => $branchItem->id]) }}" class="{{ $currentStoreId == $branchItem->id ? 'active' : '' }}">
              <i class="bi bi-building"></i>
              <div>
                <b>{{ $branchItem->name }}</b>
                <small>{{ $branchItem->address ?? ($branchItem->name == 'Warehouse' ? 'Central Warehouse' : 'Store Branch') }}</small>
              </div>
            </a>
          @endforeach
        </div>
      </div>

      <!-- Date Range Filter -->
      <div class="lh-date-wrap" id="lhDateWrap" style="line-height: normal;">
        <div class="lh-date-btn" id="lhDateBtn" title="Filter by date range">
          <i class="bi bi-calendar3"></i>
          <div class="lh-box-text">
            <small>Date range</small>
            <b id="lhDateLabel">{{ $activeDateLabel }}</b>
          </div>
          <i class="bi bi-chevron-down lh-chevron-muted"></i>
        </div>
        <div class="lh-dropdown lh-date-dropdown" id="lhDateDropdown">
          <div class="lh-date-head">
            <div class="lh-dropdown-header">Quick Date Range</div>
            <div class="lh-fy" id="lhFyWrap">
              <button type="button" class="lh-fy-btn" id="lhFyBtn" title="Select Financial Year">
                <span>Financial Year</span>
                <i class="bi bi-chevron-down"></i>
              </button>
              <div class="lh-fy-menu" id="lhFyMenu">
                @php
                  $currentYear = now()->year;
                  $currentMonth = now()->month;
                  $currentFYStart = $currentMonth >= 4 ? $currentYear : $currentYear - 1;
                  $financialYears = [];
                  for ($i = 0; $i < 5; $i++) {
                      $start = $currentFYStart - $i;
                      $financialYears[] = $start . '-' . ($start + 1);
                  }
                @endphp
                @foreach ($financialYears as $fy)
                  <button type="button" class="lh-fy-option {{ request('date_label') == ('FY ' . $fy) ? 'active' : '' }}" data-fy="{{ $fy }}">
                    <div>
                      <b>FY {{ $fy }}</b>
                    </div>
                    @if(request('date_label') == ('FY ' . $fy))
                      <i class="bi bi-check2 text-primary"></i>
                    @endif
                  </button>
                @endforeach
              </div>
            </div>
          </div>
          <div class="lh-date-presets-grid">
            <button type="button" class="lh-date-preset" data-preset="today">Today</button>
            <button type="button" class="lh-date-preset" data-preset="yesterday">Yesterday</button>
            <button type="button" class="lh-date-preset" data-preset="last7">Last 7 Days</button>
            <button type="button" class="lh-date-preset" data-preset="this_month">This Month</button>
            <button type="button" class="lh-date-preset" data-preset="last_month">Last Month</button>
            <button type="button" class="lh-date-preset" data-preset="current_year">Current Year</button>
          </div>
          <div class="lh-date-custom">
            <div class="lh-dropdown-header" style="padding: 8px 0 6px;">Custom Range</div>
            <div class="lh-date-inputs">
              <div>
                <label for="lhStartDate">From</label>
                <input type="date" id="lhStartDate" value="{{ $startDateVal }}">
              </div>
              <div>
                <label for="lhEndDate">To</label>
                <input type="date" id="lhEndDate" value="{{ $endDateVal }}">
              </div>
            </div>
            <button type="button" id="lhApplyDateBtn" class="lh-btn lh-btn-primary" style="width: 100%; justify-content: center; margin-top: 10px;">
              Apply Filter
            </button>
          </div>
        </div>
      </div>

      <div class="lh-divider"></div>

      <!-- Notifications -->
      <div class="lh-action-item lh-notif-wrap" id="lhNotifWrap">
        <button class="lh-icon-btn" id="lhNotifBtn" title="Notifications">
          <i class="bi bi-bell" style="font-size: 19px;"></i>
          <span class="lh-dot" id="all_unread_notificationCount" style="{{ $getCount > 0 ? '' : 'display:none;' }}">{{ $getCount }}</span>
        </button>
        <div class="lh-dropdown lh-notif-dropdown" id="lhNotifDropdown" style="width: 412px; padding: 0; border: none; border-radius: 6px; box-shadow: 0 4px 15px rgba(0,0,0,0.12); overflow: hidden;">
          <div style="width: 100%; height: 41px; background-color: #2e9ed1; display: flex; align-items: center; padding: 0 15px; justify-content: space-between;">
            <span style="color: #ffffff; font-size: 16px; font-weight: 600;">
              Notifications (<span id="all_notificationCount">{{ $getTotalCount }}</span>)
            </span>
            <a href="javascript:void(0);" onclick="fetchNotifications();" class="text-white" title="Refresh notifications" style="font-size: 14px;">
              <i class="bi bi-arrow-clockwise"></i>
            </a>
          </div>
          <div class="lh-notif-body" id="notificationList" style="max-height: 341px; overflow-y: auto; background: #fff;">
            <div class="text-center p-3 text-muted" style="font-size: 12px;">Loading notifications...</div>
          </div>
          <div id="showAllWrapper" style="padding: 10px 12px 14px 12px; background: #ffffff; border-top: 1px solid rgba(0,0,0,0.06); display: none;">
            <a href="{{ route('notifications.index') }}" style="display: block; width: 100%; background-color: #2e9ed1; color: #ffffff !important; border: none; border-radius: 4px; padding: 6px 0; font-size: 14px; font-weight: 600; text-align: center; text-decoration: none;">Show All</a>
          </div>
        </div>
      </div>

      <!-- Refresh Icon Button -->
      <a href="javascript:void(0);" onclick="window.location.reload();" class="lh-icon-btn" title="Refresh">
        <i class="bi bi-arrow-clockwise" style="font-size: 19px;"></i>
      </a>

      <!-- User Profile / Admin Info -->
      <div class="lh-user-wrap" id="lhUserWrap" style="position: relative;">
        <div class="lh-user" id="lhUserBtn" title="Account profile & options">
          <img src="{{ asset('assets/images/user/1.png') }}" class="img-fluid rounded-circle" alt="user" />
          <div style="text-align: left; line-height: 1.2;">
            <b>{{ ucfirst($currentUser->name) }}</b>
            <small>{{ ucfirst(session('role_name') ?? 'System Administrator') }}</small>
          </div>
          <i class="bi bi-chevron-down lh-chevron-muted"></i>
        </div>
        <div class="lh-dropdown lh-user-dropdown" id="lhUserDropdown" >
          <div class="card shadow-none m-0">
            <div class="card-body p-0 text-center">
              <div class="media-body profile-detail text-center">
                <img src="{{ asset('assets/images/page-img/shop.jpg') }}" alt="profile-bg" class="rounded-top img-fluid mb-2" style="height: 185px;" />
                <img src="{{ asset('assets/images/user/1.png') }}" alt="profile-img" class="rounded profile-img img-fluid avatar-70" style="width: 70px; height: 70px; object-fit: cover; margin-top: -45px; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" />
              </div>
              <div class="p-3">
                <h5 class="mb-1" style="font-size: 16px; font-weight: 800;">{{ @$currentUser->userInfo->first_name ?? $currentUser->name }}</h5>
                <p class="mb-0 text-muted" style="font-size: 12px;">Since {{ \Carbon\Carbon::parse($currentUser->created_at)->format('d F, Y') }}</p>
                <div class="d-flex align-items-center justify-content-center mt-3" style="gap: 8px;">
                  <a href="{{ route('profile.edit') }}" class="btn border" style="font-size: 13px; padding: 6px 16px;">Profile</a>
                  <form method="POST" action="{{ route('logout') }}" id="lhLogoutForm" style="margin: 0; display: inline;">
                    @csrf
                    <a href="javascript:void(0);" class="btn border" onclick="document.getElementById('lhLogoutForm').submit();" style="font-size: 13px; padding: 6px 16px; color: #e5484d; border-color: #e5484d;">
                      {{ __('Log Out') }}
                    </a>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Main Navigation -->
  <nav class="lh-nav">
    <!-- 1. Dashboard -->
    <div class="lh-nav-item">
      <a href="{{ route('dashboard') }}" class="lh-nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </div>

    <!-- 2. Inventory -->
    @if ($isAdmin || canAccess($userRoleId, 'inventory') || canAccess($userRoleId, 'product-list') || canAccess($userRoleId, 'categories'))
      @php
        $isInvActive = request()->routeIs('inventories.*', 'stock.*', 'stock-transfer.*', 'products.*', 'categories.*', 'subcategories.*', 'packsize.*');
      @endphp
      <div class="lh-nav-item">
        <button class="lh-nav-link {{ $isInvActive ? 'active' : '' }}" data-dd>
          <i class="bi bi-box-seam"></i>
          <span>Inventory</span>
          <i class="bi bi-chevron-down"></i>
        </button>
        <div class="lh-dropdown">
          @if ($isAdmin || canAccess($userRoleId, 'inventory'))
            <a href="{{ route('inventories.list') }}" class="{{ request()->routeIs('inventories.*') ? 'active' : '' }}">
              <i class="bi bi-clipboard-data"></i>
              <div>
                <b>Inventory Details</b>
                <small>Stock levels across stores</small>
              </div>
            </a>
          @endif
          @if ($isAdmin || canAccess($userRoleId, 'stock-request'))
            <a href="{{ route('stock.requestList') }}" class="{{ request()->routeIs('stock.request*') ? 'active' : '' }}">
              <i class="bi bi-inbox"></i>
              <div>
                <b>Stock Request</b>
                <small>Raise or approve requests</small>
              </div>
            </a>
          @endif
          @if ($isAdmin || canAccess($userRoleId, 'stock-transfer'))
            <a href="{{ route('stock-transfer.list') }}" class="{{ request()->routeIs('stock-transfer.*') ? 'active' : '' }}">
              <i class="bi bi-arrow-left-right"></i>
              <div>
                <b>Stock Transfer</b>
                <small>Move stock between stores</small>
              </div>
            </a>
          @endif
          @if ($isAdmin || canAccess($userRoleId, 'product-list'))
            <a href="{{ route('products.list') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
              <i class="bi bi-tags"></i>
              <div>
                <b>Products</b>
                <small>Manage product catalogue</small>
              </div>
            </a>
          @endif
          @if ($isAdmin || canAccess($userRoleId, 'categories'))
            <a href="{{ route('categories.list') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
              <i class="bi bi-folder2"></i>
              <div>
                <b>Categories</b>
                <small>Beer, Whisky, Wine, Rum...</small>
              </div>
            </a>
          @endif
        </div>
      </div>
    @endif

    <!-- 3. Stores -->
    @if ($isAdmin || canAccess($userRoleId, 'store'))
      @php
        $isStoreActive = request()->routeIs('branch.*', 'shift-manage.*', 'sales.salas-report');
      @endphp
      <div class="lh-nav-item">
        <button class="lh-nav-link {{ $isStoreActive ? 'active' : '' }}" data-dd>
          <i class="bi bi-shop-window"></i>
          <span>Stores</span>
          <i class="bi bi-chevron-down"></i>
        </button>
        <div class="lh-dropdown">
          <a href="{{ route('branch.list') }}" class="{{ request()->routeIs('branch.*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i>
            <div>
              <b>Store Manage</b>
              <small>Branches & warehouse locations</small>
            </div>
          </a>
          <a href="{{ route('shift-manage.list') }}" class="{{ request()->routeIs('shift-manage.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <div>
              <b>Shift Manage</b>
              <small>Cashier shifts and closing</small>
            </div>
          </a>
          <a href="{{ route('sales.salas-report') }}" class="{{ request()->routeIs('sales.salas-report') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i>
            <div>
              <b>Sales Report</b>
              <small>Store-wise sales breakdown</small>
            </div>
          </a>
        </div>
      </div>
    @endif

    <!-- 4. Staff -->
    @if ($isAdmin || canAccess($userRoleId, 'users'))
      <div class="lh-nav-item">
        <a href="{{ route('users.list') }}" class="lh-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
          <i class="bi bi-people-fill"></i>
          <span>Users (Staff)</span>
        </a>
      </div>
    @endif

    <!-- 5. Purchases -->
    @if ($isAdmin || canAccess($userRoleId, 'purchase'))
      @php
        $isPurchaseActive = request()->routeIs('purchase.*', 'vendor.*', 'demand-order.*');
      @endphp
      <div class="lh-nav-item">
        <button class="lh-nav-link {{ $isPurchaseActive ? 'active' : '' }}" data-dd>
          <i class="bi bi-cart3"></i>
          <span>Purchases</span>
          <i class="bi bi-chevron-down"></i>
        </button>
        <div class="lh-dropdown">
          <a href="{{ route('purchase.list') }}" class="{{ request()->routeIs('purchase.list') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <div>
              <b>List Purchases</b>
              <small>View all purchase records</small>
            </div>
          </a>
          <a href="{{ route('purchase.create') }}" class="{{ request()->routeIs('purchase.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i>
            <div>
              <b>Add Purchase</b>
              <small>Enter new stock purchase invoice</small>
            </div>
          </a>
          <a href="{{ route('vendor.list') }}" class="{{ request()->routeIs('vendor.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            <div>
              <b>Vendors</b>
              <small>Suppliers directory & balances</small>
            </div>
          </a>
          <a href="{{ route('demand-order.list') }}" class="{{ request()->routeIs('demand-order.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            <div>
              <b>Demand Order</b>
              <small>Store demand requisitions</small>
            </div>
          </a>
        </div>
      </div>
    @endif

    <!-- 6. Accounting -->
    @if ($isAdmin || canAccess($userRoleId, 'accounting'))
      @php
        $isAcctActive = request()->routeIs('accounting.*');
      @endphp
      <div class="lh-nav-item">
        <button class="lh-nav-link {{ $isAcctActive ? 'active' : '' }}" data-dd>
          <i class="bi bi-calculator"></i>
          <span>Accounting</span>
          <i class="bi bi-chevron-down"></i>
        </button>
        <div class="lh-dropdown">
          <a href="{{ route('accounting.groups.list') }}" class="{{ request()->routeIs('accounting.groups.*') ? 'active' : '' }}">
            <i class="bi bi-collection"></i>
            <div>
              <b>Groups</b>
              <small>Account chart groups</small>
            </div>
          </a>
          <a href="{{ route('accounting.ledgers.list') }}" class="{{ request()->routeIs('accounting.ledgers.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            <div>
              <b>Ledgers</b>
              <small>General ledgers and accounts</small>
            </div>
          </a>
          <a href="{{ route('accounting.vouchers.create') }}" class="{{ request()->routeIs('accounting.vouchers.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i>
            <div>
              <b>Vouchers</b>
              <small>Payment, receipt & journal entries</small>
            </div>
          </a>
        </div>
      </div>
    @endif

    <!-- 7. Customers -->
    @if ($isAdmin || canAccess($userRoleId, 'customer'))
      @php
        $isCustActive = request()->routeIs('party-users.*', 'commission-users.*');
      @endphp
      <div class="lh-nav-item">
        <button class="lh-nav-link {{ $isCustActive ? 'active' : '' }}" data-dd>
          <i class="bi bi-people"></i>
          <span>Customers</span>
          <i class="bi bi-chevron-down"></i>
        </button>
        <div class="lh-dropdown">
          <a href="{{ route('party-users.list') }}" class="{{ request()->routeIs('party-users.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i>
            <div>
              <b>Party Customer</b>
              <small>Wholesale customer directory</small>
            </div>
          </a>
          <a href="{{ route('commission-users.list') }}" class="{{ request()->routeIs('commission-users.*') ? 'active' : '' }}">
            <i class="bi bi-percent"></i>
            <div>
              <b>Commission Customer</b>
              <small>Commission clients</small>
            </div>
          </a>
        </div>
      </div>
    @endif

    <!-- 8. Reports -->
    @if ($isAdmin || canAccess($userRoleId, 'reports'))
      <div class="lh-nav-item">
        <a href="{{ route('reports.list') }}" class="lh-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
          <i class="bi bi-file-earmark-bar-graph"></i>
          <span>Reports</span>
        </a>
      </div>
    @endif

    <!-- 9. Access Control -->
    @if ($isAdmin || canAccess($userRoleId, 'roles'))
      <div class="lh-nav-item">
        <a href="{{ route('roles.list') }}" class="lh-nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
          <i class="bi bi-shield-lock"></i>
          <b>Access Control</b>
        </a>
      </div>
    @endif
  </nav>
</header>

<!-- Notification Approve Modal -->
<div class="modal fade bd-example-modal-lg" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 45%;">
    <div class="modal-content" id="modalContent"></div>
  </div>
</div>

<!-- Header Scripts -->
<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/7.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function() {
  // Positioning helper for all LiquorHub fixed dropdowns
  function closeAllDropdowns() {
    document.querySelectorAll('.lh-nav-item.open, .lh-action-item.open, .lh-store-wrap.open, .lh-date-wrap.open, .lh-user-wrap.open, .lh-fy.open')
      .forEach(function(el) { el.classList.remove('open'); });
  }

  function positionDropdown(triggerEl, dropdownEl, alignRight) {
    if (!triggerEl || !dropdownEl) return;
    var rect = triggerEl.getBoundingClientRect();
    dropdownEl.style.top = (rect.bottom + 6) + 'px';

    var ddWidth = dropdownEl.offsetWidth || 260;
    if (alignRight) {
      var rightPos = window.innerWidth - rect.right;
      dropdownEl.style.right = Math.max(10, rightPos) + 'px';
      dropdownEl.style.left = 'auto';
    } else {
      var leftPos = rect.left;
      if (leftPos + ddWidth > window.innerWidth - 10) {
        leftPos = window.innerWidth - ddWidth - 10;
      }
      dropdownEl.style.left = Math.max(10, leftPos) + 'px';
      dropdownEl.style.right = 'auto';
    }
  }

  // Nav Item Dropdowns
  document.querySelectorAll('[data-dd]').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      var item = btn.parentElement;
      var dd = item.querySelector('.lh-dropdown');
      var wasOpen = item.classList.contains('open');

      closeAllDropdowns();

      if (!wasOpen && dd) {
        item.classList.add('open');
        positionDropdown(btn, dd, false);
      }
    });
  });

  // Store Dropdown
  var storeBtn = document.getElementById('lhStoreBtn');
  var storeWrap = document.getElementById('lhStoreWrap');
  var storeDropdown = document.getElementById('lhStoreDropdown');
  if (storeBtn && storeWrap && storeDropdown) {
    storeBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      var wasOpen = storeWrap.classList.contains('open');
      closeAllDropdowns();
      if (!wasOpen) {
        storeWrap.classList.add('open');
        positionDropdown(storeBtn, storeDropdown, false);
      }
    });
  }

  // Date Range Dropdown
  var dateBtn = document.getElementById('lhDateBtn');
  var dateWrap = document.getElementById('lhDateWrap');
  var dateDropdown = document.getElementById('lhDateDropdown');
  if (dateBtn && dateWrap && dateDropdown) {
    dateBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      var wasOpen = dateWrap.classList.contains('open');
      closeAllDropdowns();
      if (!wasOpen) {
        dateWrap.classList.add('open');
        positionDropdown(dateBtn, dateDropdown, true);
      }
    });
  }

  function formatDateYMD(d) {
    var year = d.getFullYear();
    var month = String(d.getMonth() + 1).padStart(2, '0');
    var day = String(d.getDate()).padStart(2, '0');
    return year + '-' + month + '-' + day;
  }

  function applyDateRange(start, end, label) {
    var dashboardUrl = "{{ $currentStoreId ? route('dashboard.store', ['store' => $currentStoreId]) : route('dashboard') }}";
    var url = new URL(dashboardUrl, window.location.origin);
    url.searchParams.set('start_date', start);
    url.searchParams.set('end_date', end);
    url.searchParams.set('date_label', label);
    window.location.href = url.toString();
  }

  document.querySelectorAll('.lh-date-preset').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var preset = this.getAttribute('data-preset');
      var today = new Date();
      var start = new Date();
      var end = new Date();
      var label = this.textContent.trim();

      if (preset === 'yesterday') {
        start.setDate(today.getDate() - 1);
        end.setDate(today.getDate() - 1);
      } else if (preset === 'last7') {
        start.setDate(today.getDate() - 6);
      } else if (preset === 'this_month') {
        start = new Date(today.getFullYear(), today.getMonth(), 1);
      } else if (preset === 'last_month') {
        start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
        end = new Date(today.getFullYear(), today.getMonth(), 0);
      } else if (preset === 'current_year') {
        start = new Date(today.getFullYear(), 0, 1);
        end = new Date(today.getFullYear(), 11, 31);
      }

      applyDateRange(formatDateYMD(start), formatDateYMD(end), label);
    });
  });

  // Financial Year dropdown toggle
  var fyWrap = document.getElementById('lhFyWrap');
  var fyBtn = document.getElementById('lhFyBtn');
  if (fyWrap && fyBtn) {
    fyBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      fyWrap.classList.toggle('open');
    });
  }

  // Handle FY option selection
  document.querySelectorAll('.lh-fy-option').forEach(function(opt) {
    opt.addEventListener('click', function(e) {
      e.stopPropagation();
      var fy = this.getAttribute('data-fy'); // e.g. "2026-2027"
      var parts = fy.split('-');
      var startYear = parseInt(parts[0]);
      var endYear = parseInt(parts[1]);
      var start = new Date(startYear, 3, 1);    // April 1
      var end = new Date(endYear, 2, 31);       // March 31
      var label = 'FY ' + fy;
      applyDateRange(formatDateYMD(start), formatDateYMD(end), label);
    });
  });

  var applyDateBtn = document.getElementById('lhApplyDateBtn');
  if (applyDateBtn) {
    applyDateBtn.addEventListener('click', function() {
      var s = document.getElementById('lhStartDate').value;
      var e = document.getElementById('lhEndDate').value;
      if (s && e) {
        applyDateRange(s, e, s + ' → ' + e);
      }
    });
  }

  // Notifications Dropdown
  var notifBtn = document.getElementById('lhNotifBtn');
  var notifWrap = document.getElementById('lhNotifWrap');
  var notifDropdown = document.getElementById('lhNotifDropdown');
  if (notifBtn && notifWrap && notifDropdown) {
    notifBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      var wasOpen = notifWrap.classList.contains('open');
      closeAllDropdowns();
      if (!wasOpen) {
        notifWrap.classList.add('open');
        positionDropdown(notifBtn, notifDropdown, true);
      }
    });
  }

  // User Profile Dropdown
  var userBtn = document.getElementById('lhUserBtn');
  var userWrap = document.getElementById('lhUserWrap');
  var userDropdown = document.getElementById('lhUserDropdown');
  if (userBtn && userWrap && userDropdown) {
    userBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      var wasOpen = userWrap.classList.contains('open');
      closeAllDropdowns();
      if (!wasOpen) {
        userWrap.classList.add('open');
        positionDropdown(userBtn, userDropdown, true);
      }
    });
  }

  // Click outside and scroll close
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.lh-dropdown')) {
      closeAllDropdowns();
    } else {
      if (!e.target.closest('.lh-fy')) {
        var fyW = document.getElementById('lhFyWrap');
        if (fyW) fyW.classList.remove('open');
      }
    }
  });

  window.addEventListener('scroll', function() {
    closeAllDropdowns();
  }, { passive: true });

  // Ctrl + K global shortcut
  document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      var s = document.getElementById('lhSearch');
      if (s) {
        s.focus();
        s.select();
      }
    }
  });

  // Real-time search integration
  var searchInput = document.getElementById('lhSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      var query = this.value;
      var dtInput = document.querySelector('.dataTables_filter input');
      if (dtInput) {
        dtInput.value = query;
        var event = new Event('input', { bubbles: true });
        dtInput.dispatchEvent(event);
      }
    });

    searchInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        var query = this.value.trim();
        var dtInput = document.querySelector('.dataTables_filter input');
        if (query && !dtInput) {
          window.location.href = "{{ route('products.list') }}?search=" + encodeURIComponent(query);
        }
      }
    });
  }
})();

// Notifications Fetch & Real-time Integration
function fetchNotifications() {
  fetch('{{ route('notifications.get-notication') }}')
    .then(function(res) { return res.json(); })
    .then(function(data) {
      var getData = data.data;

      var unreadEl = document.getElementById('all_unread_notificationCount');
      if (unreadEl) {
        unreadEl.textContent = data.res_all_unread;
        unreadEl.style.display = data.res_all_unread > 0 ? 'flex' : 'none';
      }

      var totalEl = document.getElementById('all_notificationCount');
      if (totalEl) {
        totalEl.textContent = data.res_all;
      }

      var container = document.getElementById('notificationList');
      if (!container) return;
      container.innerHTML = '';

      if (!getData || getData.length === 0) {
        container.innerHTML = '<div class="text-center p-3 text-muted" style="font-size: 12px;">No notifications available.</div>';
        return;
      }

      getData.forEach(function(item) {
        var id = item.id || '';
        var typeClass = 'notif-type-' + (item.type || 'default');
        var typeTitle = item.type ? item.type.replace(/_/g, ' ').replace(/\b\w/g, function(c) { return c.toUpperCase(); }) : 'Notification';
        var isRead = item.status === 'read' ? 'msg_read' : 'msg_unread';

        var dt = new Date(item.created_at);
        var formattedDate = dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' });
        var formattedTime = dt.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });

        var redirectUrl = item.type === 'expire_product' ? (data.url + '/' + item.id) : '#';

        var html = '<div class="notif-row-item open-form ' + typeClass + ' ' + isRead + '" ' +
          'id="' + id + '" data-type="' + item.type + '" data-id="' + item.id + '" data-nfid="' + item.id + '" ' +
          'onclick="' + (item.type === 'expire_product' ? "window.location.href='" + redirectUrl + "'" : "") + '" style="display: flex; align-items: center; padding: 12px 15px; border-bottom: 1px solid rgba(0,0,0,0.05); text-decoration: none; cursor: pointer; background-color: ' + (item.status === 'read' ? '#ffffff' : '#eaf4fb') + ';">' +
          '<div style="width: 40px; height: 40px; flex-shrink: 0; margin-right: 12px; display: flex; align-items: center; justify-content: center; background: #f7f9fa; border-radius: 50%;">' +
            '<i class="bi bi-bell" style="font-size: 18px; color: #2e9ed1;"></i>' +
          '</div>' +
          '<div style="flex-grow: 1; min-width: 0;">' +
            '<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2px;">' +
              '<h6 style="margin: 0; font-size: 14px; font-weight: 700; color: #1e1919;">' + typeTitle + '</h6>' +
              '<small style="font-size: 10px; color: #6b7785; font-weight: 600;">' + formattedDate + ' ' + formattedTime + '</small>' +
            '</div>' +
            '<p style="margin: 0; font-size: 12px; color: #1e1919; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + (item.content || item.message || '') + '</p>' +
          '</div>' +
        '</div>';

        container.insertAdjacentHTML('beforeend', html);
      });
    })
    .catch(function(err) {
      console.error('Error fetching notifications:', err);
    });
}

// Notification approval modal handler
$(document).on('click', '.open-form', function() {
  var type = $(this).data('type');
  var id = $(this).data('id');
  var nfid = $(this).data('nfid');
  var id_get = $(this).attr('id');

  $.ajax({
    url: '/popup/form/' + type + '?id=' + id + '&nfid=' + nfid,
    type: 'GET',
    success: function(response) {
      $('#' + id_get).removeClass('msg_unread').addClass('msg_read');
      $('#modalContent').html(response);
      var modalEl = document.getElementById('approveModal');
      if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        var modal = new bootstrap.Modal(modalEl);
        modal.show();
      } else {
        $('#approveModal').modal('show');
      }
    },
    error: function() {}
  });
});

// Pusher Real-time Channel
try {
  var pusherKey = "{{ config('broadcasting.connections.pusher.key') }}";
  if (pusherKey) {
    var pusher = new Pusher(pusherKey, {
      cluster: "{{ config('broadcasting.connections.pusher.options.cluster') }}",
      encrypted: true
    });
    var channel = pusher.subscribe('drawer-channel');
    channel.bind('DrawerOpened', function(data) {
      if (data.notify_to == null) {
        Swal.fire({
          title: '📢 New Notification!',
          text: data.message + ' (Notify By: ' + data.customer + ')',
          icon: 'info',
          confirmButtonText: 'Okay'
        });
      }
      fetchNotifications();
    });
  }
} catch(e) {
  console.warn('Pusher setup omitted:', e);
}

@if (Auth::check())
  setInterval(fetchNotifications, 30000);
  fetchNotifications();
@endif
</script>