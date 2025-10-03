@extends('layouts/layoutFront')

@section('title', 'TPEDIA')
<style>
    .search-history {
        border: 1px solid #ccc;
        background: #f8f9fa;
        padding: 10px;
        max-height: 150px;
        overflow-y: auto;
        display: none;
        position: absolute;
        left: 0;
        top: 100%;
        z-index: 10;
        width: 100%;
    }
    .search-history-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 0;
        cursor: pointer;
        color: #198754;
    }
    .search-history-item:hover {
        text-decoration: underline;
    }
    .delete-history {
        background: none;
        border: none;
        color: #dc3545;
        font-size: 0.9rem;
        margin-left: 10px;
        cursor: pointer;
    }
</style>

@section('content')
    <section class="section-py first-section-pt help-center-header position-relative overflow-hidden  bg-body">
        {{-- <img class="banner-bg-img z-n1" src="../../assets/img/pages/header.png" alt="Help center header" /> --}}
        <h2 class="text-center ">Selamat Datang di <b class="text-primary">TPEDIA</b></h2>
        <p class="text-center px-4 mb-0">Topik pemecahan masalah umum: Trouble / Kerusakan / Gejala</p>
        <div class="text-center my-5">

            <form method="GET" action="{{ route('home') }}" class="d-flex justify-content-center mt-4 position-relative">
                <div style="width: 50%; position: relative;">
                    <div class="input-group">
                        <input type="text" id="searchInput" name="search" class="form-control"
                            placeholder="Cari kerusakan atau sistem operasi..." value="{{ request('search') }}" autocomplete="off" />
                        <span class="input-group-text bg-white" onclick="this.closest('form').submit()">
                            <i class="ti ti-search"></i>
                        </span>
                    </div>
                    <div class="search-history shadow-sm rounded" id="searchHistory"></div>
                </div>
            </form>
        </div>
    </section>

    @if ($troubles->count() > 0)
    <section class="section-py">
        <div class="container">
            <h4 class="text-center mb-6">Kerusakan / Gejala</h4>
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="row g-6" id="trouble-list">
                        @include('_partials.trouble-cards', ['troubles' => $troubles])
                    </div>
                    @if ($troubles->hasMorePages())
                        <div class="text-center mt-4">
                            <button id="load-more" class="btn btn-primary"
                                data-next-page="{{ $troubles->currentPage() + 1 }}">
                                Selanjutnya...
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @else
    <section class="section-py">
        <div class="container">
            <div class="text-center text-muted mt-4">
                <p>Data tidak ditemukan!</p>
            </div>
        </div>
    </div>
    @endif
@endsection

@section('page-script')
    <script>
        const input = document.getElementById('searchInput');
        const historyBox = document.getElementById('searchHistory');

        function updateHistoryBox() {
            const histories = JSON.parse(localStorage.getItem('searchHistory') || '[]');
            historyBox.innerHTML = '';
            if (histories.length > 0) {
                historyBox.style.display = 'block';
                histories.slice(-5).reverse().forEach((item, index) => {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'search-history-item';

                    const span = document.createElement('span');
                    span.textContent = item;
                    span.onclick = () => {
                        input.value = item;
                        input.form.submit();
                    };

                    const btn = document.createElement('button');
                    btn.innerHTML = '&times;';
                    btn.className = 'delete-history';
                    btn.onclick = (e) => {
                        e.stopPropagation();
                        deleteHistory(item);
                        updateHistoryBox();
                    };

                    wrapper.appendChild(span);
                    wrapper.appendChild(btn);
                    historyBox.appendChild(wrapper);
                });
            } else {
                historyBox.style.display = 'none';
            }
        }

        function deleteHistory(item) {
            let histories = JSON.parse(localStorage.getItem('searchHistory') || '[]');
            histories = histories.filter(entry => entry !== item);
            localStorage.setItem('searchHistory', JSON.stringify(histories));
        }

        input.addEventListener('focus', updateHistoryBox);
        input.addEventListener('blur', () => {
            setTimeout(() => historyBox.style.display = 'none', 150);
        });

        input.form.addEventListener('submit', () => {
            const val = input.value.trim();
            if (val !== '') {
                let histories = JSON.parse(localStorage.getItem('searchHistory') || '[]');
                if (!histories.includes(val)) {
                    histories.push(val);
                    localStorage.setItem('searchHistory', JSON.stringify(histories));
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const loadMoreBtn = document.getElementById('load-more');

            if (!loadMoreBtn) return;

            loadMoreBtn.addEventListener('click', function () {
                const btn = this;
                const nextPage = btn.getAttribute('data-next-page');
                btn.innerText = 'Loading...';
                btn.disabled = true;

                fetch(`?page=${nextPage}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(data => {
                    const container = document.getElementById('trouble-list');
                    container.insertAdjacentHTML('beforeend', data);

                    // Check if there's still more data
                    const newPage = parseInt(nextPage) + 1;
                    fetch(`?page=${newPage}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(r => r.text())
                    .then(d => {
                        if (d.trim() === '') {
                            btn.remove(); // habis datanya
                        } else {
                            btn.setAttribute('data-next-page', newPage);
                            btn.innerText = 'Selanjutnya...';
                            btn.disabled = false;
                        }
                    });
                });
            });
        });
    </script>
@endsection
