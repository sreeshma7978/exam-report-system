(function ($) {
    function reportContent() {
        return document.getElementById('exam-report-content');
    }

    function bindExamFilter() {
        $('.js-exam-filter select').each(function () {
            if (this.dataset.ajaxBound === 'true') {
                return;
            }

            this.dataset.ajaxBound = 'true';

            $(this).on('change', function () {
                var form = this.form;
                var url = form.action + '?' + new URLSearchParams(new FormData(form)).toString();

                if (typeof $.ajax !== 'function') {
                    form.submit();

                    return;
                }

                loadExamReport(url, form);
            });
        });
    }

    function bindTableSearch() {
        $('.js-table-search').each(function () {
            if (this.dataset.searchBound === 'true') {
                return;
            }

            this.dataset.searchBound = 'true';

            $(this).on('input', function () {
                var query = this.value.toLowerCase();
                var target = this.getAttribute('data-target');

                $(target + ' tbody tr').each(function () {
                    var rowText = this.innerText.toLowerCase();
                    this.style.display = rowText.indexOf(query) !== -1 ? '' : 'none';
                });
            });
        });
    }

    function bindQuestionToggles() {
        $('.js-question-toggle').each(function () {
            if (this.dataset.toggleBound === 'true') {
                return;
            }

            this.dataset.toggleBound = 'true';

            $(this).on('click', function () {
                $(this).closest('.question-card').find('.question-body').slideToggle(150);
            });
        });
    }

    function bindReportUi() {
        bindExamFilter();
        bindTableSearch();
        bindQuestionToggles();
        bindPaginationLinks();
    }

    function bindPaginationLinks() {
        $('#exam-report-content .pagination a').each(function () {
            if (this.dataset.ajaxBound === 'true') {
                return;
            }

            this.dataset.ajaxBound = 'true';

            $(this).on('click', function (event) {
                if (typeof $.ajax !== 'function') {
                    return;
                }

                event.preventDefault();
                loadExamReport(this.href, document.querySelector('.js-exam-filter'));
            });
        });
    }

    function loadExamReport(url, form, replaceHistory) {
        var content = reportContent();
        var select = form ? form.querySelector('select') : null;

        if (! content) {
            if (form) {
                form.submit();
            }

            return;
        }

        content.classList.add('is-loading');

        if (select) {
            select.disabled = true;
        }

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'html',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).done(function (html) {
            var documentFragment = new DOMParser().parseFromString(html, 'text/html');
            var freshContent = documentFragment.getElementById('exam-report-content');

            if (! freshContent) {
                window.location.assign(url);

                return;
            }

            content.innerHTML = freshContent.innerHTML;

            var freshSelect = documentFragment.querySelector('.js-exam-filter select');
            var currentSelect = document.querySelector('.js-exam-filter select');

            if (freshSelect && currentSelect) {
                currentSelect.value = freshSelect.value;
            }

            if (replaceHistory !== false && window.history && window.history.pushState) {
                window.history.pushState({ examReportUrl: url }, '', url);
            }

            bindReportUi();
        }).fail(function () {
            if (form) {
                if (select) {
                    select.disabled = false;
                }

                form.submit();
            }
        }).always(function () {
            content.classList.remove('is-loading');

            if (select) {
                select.disabled = false;
            }
        });
    }

    $(function () {
        bindReportUi();

        window.addEventListener('popstate', function () {
            var form = document.querySelector('.js-exam-filter');

            if (! form || typeof $.ajax !== 'function') {
                window.location.reload();

                return;
            }

            var currentUrl = window.location.href;
            var examId = new URL(currentUrl).searchParams.get('exam_id');
            var select = form.querySelector('select');

            if (select && examId) {
                select.value = examId;
            }

            loadExamReport(currentUrl, form, false);
        });
    });
}(window.jQuery));
