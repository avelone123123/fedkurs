/**
 * JavaScript для админ-панели
 */

// ===== ПЕРЕКЛЮЧЕНИЕ ВКЛАДОК =====
function showTab(tabName) {
    // Скрываем все вкладки
    const tabs = document.querySelectorAll('.tab-content');
    tabs.forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Убираем активный класс у всех кнопок
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Показываем выбранную вкладку
    const activeTab = document.getElementById(tabName + '-tab');
    if (activeTab) {
        activeTab.classList.add('active');
    }
    
    // Активируем соответствующую кнопку
    event.target.classList.add('active');
}

// ===== ПОКАЗАТЬ/СКРЫТЬ ФОРМУ =====
function toggleForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        if (form.style.display === 'none' || !form.style.display) {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }
}

// ===== ПОДТВЕРЖДЕНИЕ УДАЛЕНИЯ =====
document.addEventListener('DOMContentLoaded', function() {
    const deleteLinks = document.querySelectorAll('a[href*="delete"]');
    
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Вы уверены, что хотите удалить этот элемент?')) {
                e.preventDefault();
            }
        });
    });
});

// ===== ВАЛИДАЦИЯ ФОРМ =====
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.admin-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredInputs = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredInputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#ef4444';
                    
                    setTimeout(() => {
                        input.style.borderColor = '';
                    }, 3000);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Пожалуйста, заполните все обязательные поля');
            }
        });
    });
});

// ===== ФИЛЬТРАЦИЯ ТАБЛИЦ =====
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    input.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// ===== СОРТИРОВКА ТАБЛИЦ =====
function sortTable(tableId, columnIndex) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();
        
        if (!isNaN(aValue) && !isNaN(bValue)) {
            return parseFloat(aValue) - parseFloat(bValue);
        }
        
        return aValue.localeCompare(bValue);
    });
    
    rows.forEach(row => tbody.appendChild(row));
}

// ===== ЭКСПОРТ ДАННЫХ В CSV =====
function exportToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = Array.from(cols).map(col => {
            return '"' + col.textContent.trim() + '"';
        });
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    
    if (link.download !== undefined) {
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

// ===== ОБНОВЛЕНИЕ СТАТИСТИКИ В РЕАЛЬНОМ ВРЕМЕНИ =====
function updateStats() {
    fetch('admin_stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.users) {
                document.querySelector('.stat-card:nth-child(1) .stat-number').textContent = data.users;
            }
            if (data.courses) {
                document.querySelector('.stat-card:nth-child(2) .stat-number').textContent = data.courses;
            }
            if (data.purchases) {
                document.querySelector('.stat-card:nth-child(3) .stat-number').textContent = data.purchases;
            }
            if (data.revenue) {
                document.querySelector('.stat-card:nth-child(4) .stat-number').textContent = 
                    new Intl.NumberFormat('ru-RU').format(data.revenue) + ' ₽';
            }
        })
        .catch(error => {
            console.error('Ошибка обновления статистики:', error);
        });
}

// Обновляем статистику каждые 30 секунд
setInterval(updateStats, 30000);

// ===== ПРЕДПРОСМОТР ИЗОБРАЖЕНИЙ =====
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!input.files || !input.files[0] || !preview) return;
    
    const reader = new FileReader();
    
    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };
    
    reader.readAsDataURL(input.files[0]);
}

// ===== АВТОСОХРАНЕНИЕ ФОРМ =====
function autoSaveForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    const inputs = form.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
        // Загружаем сохраненные данные
        const savedValue = localStorage.getItem('autosave_' + input.name);
        if (savedValue && !input.value) {
            input.value = savedValue;
        }
        
        // Сохраняем при изменении
        input.addEventListener('input', function() {
            localStorage.setItem('autosave_' + this.name, this.value);
        });
    });
    
    // Очищаем автосохранение после успешной отправки
    form.addEventListener('submit', function() {
        inputs.forEach(input => {
            localStorage.removeItem('autosave_' + input.name);
        });
    });
}

// ===== МАССОВЫЕ ДЕЙСТВИЯ =====
function toggleSelectAll(checkboxId, tableId) {
    const checkbox = document.getElementById(checkboxId);
    const table = document.getElementById(tableId);
    
    if (!checkbox || !table) return;
    
    checkbox.addEventListener('change', function() {
        const checkboxes = table.querySelectorAll('tbody input[type="checkbox"]');
        checkboxes.forEach(cb => {
            cb.checked = this.checked;
        });
    });
}

function getSelectedItems(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return [];
    
    const selected = [];
    const checkboxes = table.querySelectorAll('tbody input[type="checkbox"]:checked');
    
    checkboxes.forEach(cb => {
        const row = cb.closest('tr');
        const id = row.dataset.id || row.querySelector('[data-id]')?.dataset.id;
        if (id) selected.push(id);
    });
    
    return selected;
}

function bulkDelete(tableId, endpoint) {
    const selected = getSelectedItems(tableId);
    
    if (selected.length === 0) {
        alert('Выберите элементы для удаления');
        return;
    }
    
    if (!confirm(`Удалить выбранные элементы (${selected.length})?`)) {
        return;
    }
    
    fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ ids: selected })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Ошибка при удалении');
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        alert('Произошла ошибка');
    });
}

// ===== КОПИРОВАНИЕ В БУФЕР ОБМЕНА =====
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('Скопировано в буфер обмена', 'success');
        });
    } else {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        showNotification('Скопировано в буфер обмена', 'success');
    }
}

// ===== УВЕДОМЛЕНИЯ =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `admin-notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        background-color: ${type === 'success' ? '#22c55e' : type === 'error' ? '#ef4444' : '#2563eb'};
        color: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        animation: slideIn 0.3s;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// ===== РЕДАКТИРОВАНИЕ КУРСА =====
function editCourse(course) {
    // Показываем форму редактирования
    const form = document.getElementById('edit-course-form');
    if (form) {
        form.style.display = 'block';
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    // Заполняем поля формы
    document.getElementById('edit_course_id').value = course.id || '';
    document.getElementById('edit_title').value = course.title || '';
    document.getElementById('edit_description').value = course.description || '';
    document.getElementById('edit_full_description').value = course.full_description || '';
    document.getElementById('edit_category').value = course.category || '';
    document.getElementById('edit_price').value = course.price || 0;
    document.getElementById('edit_old_price').value = course.old_price || 0;
    document.getElementById('edit_discount').value = course.discount || 0;
    document.getElementById('edit_lessons_count').value = course.lessons_count || 0;
    document.getElementById('edit_duration').value = course.duration || '';
    document.getElementById('edit_type').value = course.type || 'pp';
    document.getElementById('edit_start_date').value = course.start_date || '';
    document.getElementById('edit_certificate_type').value = course.certificate_type || 'Удостоверение о повышении квалификации';
}

console.log('Админ-панель инициализирована');
