const toastEl = document.getElementById('toast');
const toastBody = document.getElementById('toastMessage');
const toast = new bootstrap.Toast(toastEl, { delay: 3000 });

function showToast(message, type) {
toastBody.textContent = message;
toastEl.className = 'toast text-bg-' + type;
toast.show();
}

function loadTable() {
$('#personasTableBody').html('<tr><td colspan="7" class="text-center text-muted">Cargando...</td></tr>');

$.get('api/list.php', function (res) {
    const tbody = $('#personasTableBody');
    tbody.empty();

    if (!res.data || res.data.length === 0) {
        tbody.html('<tr><td colspan="7" class="text-center text-muted">No hay registros</td></tr>');
        return;
    }

    res.data.forEach(function (row) {
        tbody.append(
            '<tr>' +
                '<td>' + row.id + '</td>' +
                '<td>' + escapeHtml(row.nombre) + '</td>' +
                '<td>' + escapeHtml(row.correo) + '</td>' +
                '<td>' + escapeHtml(row.ciudad) + '</td>' +
                '<td>' + escapeHtml(row.pais) + '</td>' +
                '<td>' + escapeHtml(row.telefono) + '</td>' +
                '<td class="table-actions">' +
                    '<button class="btn btn-sm btn-warning me-1 btn-edit" data-id="' + row.id + '"><i class="bi bi-pencil"></i></button>' +
                    '<button class="btn btn-sm btn-danger btn-delete" data-id="' + row.id + '"><i class="bi bi-trash"></i></button>' +
                '</td>' +
            '</tr>'
        );
    });
}).fail(function () {
    $('#personasTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error al cargar los datos</td></tr>');
});
}

function escapeHtml(text) {
if (!text) return '';
return $('<span>').text(text).html();
}

// --- CREATE ---
$('#btnCreate').on('click', function () {
const form = $('#createForm');
const data = form.serialize();

$.post('api/create.php', data, function (res) {
    form[0].reset();
    $('#createModal').modal('hide');
    showToast(res.message, 'success');
    loadTable();
}).fail(function (xhr) {
    const res = xhr.responseJSON || { message: 'Error al crear' };
    showToast(res.message, 'danger');
});
});

// --- EDIT (cargar datos) ---
$(document).on('click', '.btn-edit', function () {
const id = $(this).data('id');

$.get('api/get.php', { id: id }, function (res) {
    const d = res.data;
    $('#editId').val(d.id);
    $('#editNombre').val(d.nombre);
    $('#editCorreo').val(d.correo);
    $('#editCiudad').val(d.ciudad);
    $('#editPais').val(d.pais);
    $('#editTelefono').val(d.telefono);
    $('#editModal').modal('show');
}).fail(function (xhr) {
    const res = xhr.responseJSON || { message: 'Error al obtener registro' };
    showToast(res.message, 'danger');
});
});

// --- UPDATE ---
$('#btnUpdate').on('click', function () {
const data = $('#editForm').serialize();

$.ajax({
    url: 'api/update.php',
    type: 'PUT',
    data: data,
    success: function (res) {
        $('#editModal').modal('hide');
        showToast(res.message, 'success');
        loadTable();
    },
    error: function (xhr) {
        const res = xhr.responseJSON || { message: 'Error al actualizar' };
        showToast(res.message, 'danger');
    }
});
});

// --- DELETE ---
$(document).on('click', '.btn-delete', function () {
const id = $(this).data('id');

if (!confirm('¿Estás seguro de eliminar este registro?')) return;

$.ajax({
    url: 'api/delete.php',
    type: 'DELETE',
    data: { id: id },
    success: function (res) {
        showToast(res.message, 'success');
        loadTable();
    },
    error: function (xhr) {
        const res = xhr.responseJSON || { message: 'Error al eliminar' };
        showToast(res.message, 'danger');
    }
});
});

$(document).ready(function () {
loadTable();

$('#createModal').on('hidden.bs.modal', function () {
    $('#createForm')[0].reset();
});
});
