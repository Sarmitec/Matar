// ===== Matar Store - main.js =====
document.addEventListener('DOMContentLoaded', function() {

    // Mobile menu toggle
    const menuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('open');
            this.classList.toggle('active');
        });
    }

    // Back to top
    const backBtn = document.createElement('button');
    backBtn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    backBtn.className = 'back-to-top';
    backBtn.title = 'العودة للأعلى';
    backBtn.setAttribute('aria-label', 'العودة للأعلى');
    document.body.appendChild(backBtn);

    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backBtn.classList.add('visible');
        } else {
            backBtn.classList.remove('visible');
        }
    });

    backBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Category filter (AJAX)
    const categoryLinks = document.querySelectorAll('.category-link');
    const searchInput = document.getElementById('searchInput');
    const searchCategory = document.getElementById('searchCategory');
    const tableBody = document.getElementById('productsTableBody');
    const tableEmpty = document.getElementById('tableEmptyState');
    const suggestionsBox = document.getElementById('searchSuggestions');

    if (categoryLinks.length) {
        categoryLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                categoryLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                if (searchCategory) {
                    searchCategory.value = this.dataset.category;
                }
                loadProducts();
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);
            if (this.value.trim().length > 0) {
                searchTimer = setTimeout(function() {
                    loadProducts();
                    loadSuggestions();
                }, 300);
            } else {
                suggestionsBox.style.display = 'none';
                clearTimeout(searchTimer);
            }
        });

        searchInput.addEventListener('focus', function() {
            if (this.value.trim().length > 0) {
                loadSuggestions();
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (suggestionsBox && !e.target.closest('.search-wrapper')) {
            suggestionsBox.style.display = 'none';
        }
    });

    if (suggestionsBox) {
        suggestionsBox.addEventListener('click', function(e) {
            const item = e.target.closest('.suggestion-item');
            if (!item) return;
            const id = item.dataset.id;
            const name = item.querySelector('.suggestion-name')?.textContent?.trim() || '';
            if (searchInput) {
                searchInput.value = name;
            }
            suggestionsBox.style.display = 'none';
            loadProducts();
        });
    }

    // Traditional form submit (fallback)
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            if (suggestionsBox) suggestionsBox.style.display = 'none';
        });
    }

    function buildUrl() {
        const q = searchInput ? encodeURIComponent(searchInput.value.trim()) : '';
        const cat = searchCategory ? searchCategory.value : '';
        return '/Matar/api/search.php?q=' + q + '&category_id=' + cat;
    }

    function loadProducts() {
        if (!tableBody) return;
        const url = buildUrl();
        fetch(url)
            .then(r => r.json())
            .then(data => renderTable(data.results))
            .catch(() => { });
    }

    function loadSuggestions() {
        if (!suggestionsBox || !searchInput) return;
        const q = searchInput.value.trim();
        if (q.length === 0) {
            suggestionsBox.style.display = 'none';
            return;
        }
        const cat = searchCategory ? searchCategory.value : '';
        const url = '/Matar/api/search.php?q=' + encodeURIComponent(q) + '&category_id=' + cat;
        fetch(url)
            .then(r => r.json())
            .then(data => {
                if (data.results.length === 0) {
                    suggestionsBox.innerHTML = '<div class="suggestion-empty">لا توجد نتائج</div>';
                } else {
                    suggestionsBox.innerHTML = data.results.map(p => {
                        const img = p.image
                            ? '<img src="/Matar/uploads/products/' + p.image + '" alt="">'
                            : '<i class="fas fa-book book-icon"></i>';
                        return '<div class="suggestion-item" data-id="' + p.id + '">' +
                            '<div class="suggestion-image">' + img + '</div>' +
                            '<div class="suggestion-info">' +
                                '<div class="suggestion-name">' + escapeHtml(p.name) + '</div>' +
                                '<div class="suggestion-meta">' + p.price + ' ' + p.currency + '</div>' +
                            '</div>' +
                        '</div>';
                    }).join('');
                }
                suggestionsBox.style.display = 'block';
            })
            .catch(() => {
                suggestionsBox.style.display = 'none';
            });
    }

    function renderTable(products) {
        if (!tableBody) return;
        if (products.length === 0) {
            tableBody.innerHTML = '';
            if (tableEmpty) tableEmpty.style.display = 'block';
            return;
        }
        if (tableEmpty) tableEmpty.style.display = 'none';

        tableBody.innerHTML = products.map(p => {
            const stockHtml = p.stock > 0
                ? '<span class="stock-available"><i class="fas fa-check-circle"></i> متوفر</span>' +
                  '<span class="stock-count">(' + p.stock + ' نسخة)</span>'
                : '<span class="stock-out"><i class="fas fa-times-circle"></i> نفذت الكمية</span>';

            const actionHtml = p.stock > 0
                ? '<form action="/Matar/cart-add.php" method="POST" class="add-to-cart-form add-to-cart-form-table">' +
                      '<input type="hidden" name="product_id" value="' + p.id + '">' +
                      '<input type="hidden" name="quantity" value="1">' +
                      '<button type="submit" class="btn btn-primary btn-sm btn-table"><i class="fas fa-cart-plus"></i> أضف للسلة</button>' +
                  '</form>'
                : '<button class="btn btn-outline btn-sm btn-table" disabled><i class="fas fa-ban"></i> غير متوفر</button>';

            const img = p.image
                ? '<img src="/Matar/uploads/products/' + p.image + '" alt="' + escapeHtml(p.name) + '" onerror="this.style.display=\'none\'; this.parentElement.innerHTML=\'<i class=\\'fas fa-book book-icon\\'></i>\';">'
                : '<i class="fas fa-book book-icon"></i>';

            const badge = p.featured ? '<span class="product-badge-table">مميز</span>' : '';

            const category = p.category_name
                ? '<span class="category-badge">' + escapeHtml(p.category_name) + '</span>'
                : '<span class="text-light">—</span>';

            return '<tr data-product-id="' + p.id + '">' +
                '<td>' +
                    '<div class="product-cell-info">' +
                        '<div class="product-cell-image">' + img + badge + '</div>' +
                        '<span class="product-cell-name">' + escapeHtml(p.name) + '</span>' +
                    '</div>' +
                '</td>' +
                '<td>' + category + '</td>' +
                '<td>' +
                    '<span class="price-value">' + p.price + '</span>' +
                    '<span class="currency">' + p.currency + '</span>' +
                '</td>' +
                '<td>' + stockHtml + '</td>' +
                '<td>' + actionHtml + '</td>' +
            '</tr>';
        }).join('');

        rebindCartForms();
    }

    function escapeHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function rebindCartForms() {
        document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
            if (form.dataset.bound) return;
            form.dataset.bound = '1';
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = form.querySelector('button');
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإضافة...';
                const formData = new FormData(form);
                fetch(form.action, {
                    method: 'POST',
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        upsertCartCount(data.cartCount);
                        btn.innerHTML = '<i class="fas fa-check"></i> تمت الإضافة';
                        btn.style.background = '#27ae60';
                        setTimeout(function() {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                            btn.style.background = '';
                        }, 1500);
                    } else {
                        btn.innerHTML = '<i class="fas fa-exclamation-circle"></i> خطأ';
                        setTimeout(function() {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                        }, 1500);
                        alert(data.message || 'حدث خطأ');
                    }
                })
                .catch(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
            });
        });
    }

    function upsertCartCount(count) {
        const el = document.getElementById('cartCount');
        if (el) {
            el.textContent = count;
            el.style.display = 'flex';
        }
    }

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (mainNav && mainNav.classList.contains('open') &&
            !mainNav.contains(e.target) &&
            !menuToggle.contains(e.target)) {
            mainNav.classList.remove('open');
            menuToggle.classList.remove('active');
        }
    });

    // Close dropdowns when clicking outside
    const dropdowns = document.querySelectorAll('.user-dropdown');
    const menuBtns = document.querySelectorAll('.user-menu-btn');
    menuBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const dropdown = this.parentElement.querySelector('.user-dropdown');
            if (dropdown) {
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            }
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-menu')) {
            dropdowns.forEach(d => d.style.display = 'none');
        }
    });
});
