import './bootstrap';
import 'bootstrap';
import $ from 'jquery';

window.$ = window.jQuery = $;

// Pertemuan 9/12: Cek ketersediaan kursus pada form enrollment
$(document).on('change', '#course_id', function () {
    const id = this.value;

    if (!id) {
        $('#availability')
            .removeClass('alert-success alert-danger alert-warning')
            .addClass('alert-secondary')
            .text('Pilih kursus untuk melihat kuota dan status.');
        return;
    }

    $('#availability')
        .removeClass('alert-success alert-danger alert-warning')
        .addClass('alert-secondary')
        .text('Memuat ketersediaan...');

    $.ajax({
        url: `/availability/${id}`,
        method: 'GET',
        dataType: 'json',
        success(data) {
            const status = data.status.charAt(0).toUpperCase() + data.status.slice(1);
            const open = data.status === 'open';

            $('#availability')
                .removeClass('alert-secondary alert-danger alert-warning alert-success')
                .addClass(open ? 'alert-success' : 'alert-warning')
                .text(`${data.code} · ${data.name}. Kuota ${data.quota}, status ${status}.`);
        },
        error() {
            $('#availability')
                .removeClass('alert-secondary alert-success alert-warning')
                .addClass('alert-danger')
                .text('Gagal memuat ketersediaan kursus.');
        }
    });
});

// Pertemuan 13: Progressive Enhancement Live Search (debounce 300ms), Filter Status & Ajax Pagination
let searchTimer = null;
let activeCourseRequest = null;

function loadCourses(customUrl = null) {
    const form = $('#course-search-form');
    if (!form.length) {
        return;
    }

    const baseAction = form.attr('action') || window.location.pathname;
    const targetUrl = customUrl
        ? new URL(customUrl, window.location.origin)
        : new URL(baseAction, window.location.origin);

    const q = ($('#live-search').val() || '').trim();
    const status = ($('#status-filter').val() || '').trim();

    if (!customUrl) {
        if (q !== '') {
            targetUrl.searchParams.set('q', q);
        } else {
            targetUrl.searchParams.delete('q');
        }

        if (status !== '') {
            targetUrl.searchParams.set('status', status);
        } else {
            targetUrl.searchParams.delete('status');
        }
    }

    // URL bersih untuk address bar browser (tanpa partial=1)
    const displayUrl = new URL(targetUrl.toString());
    displayUrl.searchParams.delete('partial');

    // URL request Ajax (dengan partial=1)
    targetUrl.searchParams.set('partial', '1');

    if (activeCourseRequest) {
        activeCourseRequest.abort();
    }

    $('#course-error').addClass('d-none');
    $('#course-loading').removeClass('d-none');

    activeCourseRequest = $.get(targetUrl.toString())
        .done(function (html) {
            $('#course-results').replaceWith(html);
            window.history.replaceState({}, '', displayUrl.toString());
        })
        .fail(function (xhr, textStatus) {
            if (textStatus !== 'abort') {
                $('#course-error').removeClass('d-none');
            }
        })
        .always(function () {
            $('#course-loading').addClass('d-none');
            activeCourseRequest = null;
        });
}

$(document).on('input', '#live-search', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
        loadCourses();
    }, 300);
});

$(document).on('change', '#status-filter', function () {
    clearTimeout(searchTimer);
    loadCourses();
});

$(document).on('click', '#course-results .pagination a', function (e) {
    e.preventDefault();
    const href = $(this).attr('href');
    if (href) {
        loadCourses(href);
    }
});
