@include('components.g-header')
    @include('components.nav')

    <main class="nxl-container">
        <div class="nxl-content">
            
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Order History</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item">Orders</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <a href="{{ route('order.create') }}" class="btn btn-primary">
                        <i class="feather-plus me-2"></i> New Order
                    </a>
                </div>
            </div>

            <div class="main-content">
                <div class="row">
                    <div class="col-12"> 
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center w-100">
                                    <h5 class="card-title mb-0">Your Orders</h5>
                                    <button onclick="window.location.reload()" class="btn btn-sm btn-light">
                                        <i class="feather-refresh-cw me-1"></i> Refresh Status
                                    </button>
                                </div>
                            </div>

                            {{-- Filter Bar --}}
                            <div class="card-body border-bottom p-3">
                                <form method="GET" action="{{ route('orders.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                                    @php
                                        $statuses = [
                                            ''           => ['label' => 'All Orders',  'icon' => 'feather-list',        'active' => 'btn-secondary',  'text' => 'text-white'],
                                            'pending'    => ['label' => 'Pending',     'icon' => 'feather-clock',       'active' => 'btn-primary',    'text' => 'text-white'],
                                            'processing' => ['label' => 'Processing',  'icon' => 'feather-loader',      'active' => 'btn-warning',    'text' => 'text-white'],
                                            'completed'  => ['label' => 'Completed',   'icon' => 'feather-check-circle','active' => 'btn-success',    'text' => 'text-white'],
                                            'partial'    => ['label' => 'Partial',     'icon' => 'feather-pie-chart',   'active' => 'btn-info',       'text' => 'text-white'],
                                            'cancelled'  => ['label' => 'Cancelled',   'icon' => 'feather-x-circle',    'active' => 'btn-danger',     'text' => 'text-white'],
                                        ];
                                        $current = request('status', '');

                                        $statusMeta = [
                                            'completed'  => ['badge' => 'bg-soft-success text-success', 'icon' => 'feather-check-circle', 'label' => 'Completed'],
                                            'processing' => ['badge' => 'bg-soft-warning text-warning', 'icon' => 'feather-loader',        'label' => 'Processing'],
                                            'pending'    => ['badge' => 'bg-soft-primary text-primary', 'icon' => 'feather-clock',         'label' => 'Pending'],
                                            'partial'    => ['badge' => 'bg-soft-info text-info',       'icon' => 'feather-pie-chart',     'label' => 'Partial'],
                                            'cancelled'  => ['badge' => 'bg-soft-danger text-danger',   'icon' => 'feather-x-circle',      'label' => 'Cancelled (Refunded)'],
                                        ];
                                    @endphp

                                    @foreach($statuses as $value => $meta)
                                        <button type="submit" name="status" value="{{ $value }}"
                                            class="btn btn-sm {{ $current === $value ? $meta['active'] : 'btn-light' }}">
                                            <i class="{{ $meta['icon'] }} me-1"></i>
                                            {{ $meta['label'] }}
                                        </button>
                                    @endforeach
                                </form>
                            </div>

                            {{-- Orders Card Grid --}}
                            <div class="card-body p-3">
                                @forelse($orders as $order)
                                    @php
                                        $meta = $statusMeta[$order->status] ?? ['badge' => 'bg-soft-secondary text-secondary', 'icon' => 'feather-circle', 'label' => ucfirst($order->status)];
                                    @endphp
                                    <div class="card border mb-3 order-card"
                                         role="button"
                                         data-bs-toggle="modal"
                                         data-bs-target="#orderDetailsModal"
                                         data-id="{{ $order->id }}"
                                         data-service="{{ $order->service_name }}"
                                         data-link="{{ $order->link }}"
                                         data-quantity="{{ number_format($order->quantity) }}"
                                         data-charge="₦{{ number_format($order->charge, 2) }}"
                                         data-status-badge="{{ $meta['badge'] }}"
                                         data-status-icon="{{ $meta['icon'] }}"
                                         data-status-label="{{ $meta['label'] }}"
                                         data-date="{{ $order->created_at->format('M d, Y \a\t h:i A') }}"
                                         data-date-relative="{{ $order->created_at->diffForHumans() }}"
                                         data-api-order-id="{{ $order->api_order_id ?? '' }}"
                                         data-can-check-status="{{ ($order->api_order_id && in_array($order->status, ['pending', 'processing'])) ? '1' : '0' }}"
                                         data-check-status-url="{{ $order->api_order_id ? route('orders.check-status', $order->id) : '' }}">
                                        <div class="card-body p-3">
                                            <div class="row align-items-center g-3">

                                                <div class="col-lg-2 col-md-3 col-6">
                                                    <div class="fs-11 text-muted mb-1">Order ID</div>
                                                    <div class="fw-semibold">#{{ substr($order->id, 0, 8) }}...</div>
                                                </div>

                                                <div class="col-lg-3 col-md-4 col-6">
                                                    <div class="fs-11 text-muted mb-1">Service</div>
                                                    <div class="fw-semibold text-truncate-1-line">{{ $order->service_name }}</div>
                                                </div>

                                                <div class="col-lg-3 col-md-5 col-8">
                                                    <div class="fs-11 text-muted mb-1">Link</div>
                                                    <a href="{{ $order->link }}" target="_blank" onclick="event.stopPropagation()" class="text-truncate d-block" style="max-width: 220px;">
                                                        {{ Str::limit($order->link, 32) }}
                                                    </a>
                                                </div>

                                                <div class="col-lg-1 col-md-4 col-4">
                                                    <div class="fs-11 text-muted mb-1">Quantity</div>
                                                    <div class="fw-semibold">{{ number_format($order->quantity) }}</div>
                                                </div>

                                                <div class="col-lg-1 col-md-4 col-4">
                                                    <div class="fs-11 text-muted mb-1">Charge</div>
                                                    <div class="fw-semibold">₦{{ number_format($order->charge, 2) }}</div>
                                                </div>

                                                <div class="col-lg-1 col-md-4 col-4">
                                                    <div class="fs-11 text-muted mb-1">Status</div>
                                                    <span class="badge {{ $meta['badge'] }}">
                                                        <i class="{{ $meta['icon'] }} me-1"></i> {{ $meta['label'] }}
                                                    </span>
                                                </div>

                                                <div class="col-lg-1 col-md-3 col-6">
                                                    <div class="fs-11 text-muted mb-1">Date</div>
                                                    <div class="fs-12">{{ $order->created_at->diffForHumans() }}</div>
                                                </div>

                                                <div class="col-lg-auto col-md-3 col-6 ms-md-auto text-md-end">
                                                    @if($order->api_order_id && in_array($order->status, ['pending', 'processing']))
                                                        <a href="{{ route('orders.check-status', $order->id) }}" 
                                                           onclick="event.stopPropagation()"
                                                           class="btn btn-sm btn-light" 
                                                           title="Check Status">
                                                            <i class="feather-refresh-cw"></i>
                                                        </a>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <div class="text-muted mb-3">
                                            @if($current)
                                                No {{ ucfirst($current) }} orders found.
                                            @else
                                                No orders found.
                                            @endif
                                        </div>
                                        @if($current)
                                            <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm me-2">View All Orders</a>
                                        @endif
                                        <a href="{{ route('order.create') }}" class="btn btn-primary btn-sm">Place Your First Order</a>
                                    </div>
                                @endforelse
                            </div>

                            <!-- Pagination -->
                            <div class="card-footer">
                                {{ $orders->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- Order Details Modal --}}
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="fs-11 text-muted mb-1">Order ID</div>
                            <div class="fw-semibold" id="odOrderId">—</div>
                        </div>
                        <div class="col-12">
                            <div class="fs-11 text-muted mb-1">Service</div>
                            <div class="fw-semibold" id="odService">—</div>
                        </div>
                        <div class="col-12">
                            <div class="fs-11 text-muted mb-1">Link</div>
                            <a href="#" target="_blank" id="odLink" class="text-break d-block">—</a>
                        </div>
                        <div class="col-6">
                            <div class="fs-11 text-muted mb-1">Quantity</div>
                            <div class="fw-semibold" id="odQuantity">—</div>
                        </div>
                        <div class="col-6">
                            <div class="fs-11 text-muted mb-1">Charge</div>
                            <div class="fw-semibold" id="odCharge">—</div>
                        </div>
                        <div class="col-6">
                            <div class="fs-11 text-muted mb-1">Status</div>
                            <span class="badge" id="odStatus">—</span>
                        </div>
                        <div class="col-6">
                            <div class="fs-11 text-muted mb-1">Placed</div>
                            <div class="fw-semibold" id="odDate">—</div>
                            <div class="fs-12 text-muted" id="odDateRelative"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <a href="#" id="odCheckStatusBtn" class="btn btn-primary" style="display:none;">
                        <i class="feather-refresh-cw me-1"></i> Check Status
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('components.g-footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var orderDetailsModal = document.getElementById('orderDetailsModal');

            orderDetailsModal.addEventListener('show.bs.modal', function (event) {
                var card = event.relatedTarget;
                if (!card) return;

                document.getElementById('odOrderId').textContent = card.getAttribute('data-id');
                document.getElementById('odService').textContent = card.getAttribute('data-service');

                var link = card.getAttribute('data-link');
                var linkEl = document.getElementById('odLink');
                linkEl.href = link;
                linkEl.textContent = link;

                document.getElementById('odQuantity').textContent = card.getAttribute('data-quantity');
                document.getElementById('odCharge').textContent = card.getAttribute('data-charge');

                var statusEl = document.getElementById('odStatus');
                statusEl.className = 'badge ' + card.getAttribute('data-status-badge');
                statusEl.innerHTML = '<i class="' + card.getAttribute('data-status-icon') + ' me-1"></i> ' + card.getAttribute('data-status-label');

                document.getElementById('odDate').textContent = card.getAttribute('data-date');
                document.getElementById('odDateRelative').textContent = card.getAttribute('data-date-relative');

                var apiOrderId = card.getAttribute('data-api-order-id');
                var apiOrderWrap = document.getElementById('odApiOrderWrap');
                if (apiOrderId) {
                    document.getElementById('odApiOrderId').textContent = apiOrderId;
                    apiOrderWrap.style.display = '';
                } else {
                    apiOrderWrap.style.display = 'none';
                }

                var checkBtn = document.getElementById('odCheckStatusBtn');
                if (card.getAttribute('data-can-check-status') === '1') {
                    checkBtn.href = card.getAttribute('data-check-status-url');
                    checkBtn.style.display = '';
                } else {
                    checkBtn.style.display = 'none';
                }
            });
        });
    </script>

</body>
</html>