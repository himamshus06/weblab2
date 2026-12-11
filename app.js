$(function () {
    const $statement = $('#statement');
    const $count = $('#statement-count');
    const $form = $('.application-form');

    function updateStatementCount() {
        $count.text(`${Array.from($statement.val()).length} / 800`);
    }

    updateStatementCount();

    $statement.on('input', updateStatementCount);

    $form.on('submit', function (event) {
        const form = this;

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            $(form).find(':invalid').first().trigger('focus');
            return;
        }

        $(form).addClass('is-submitting');
        $(form).find('button[type="submit"]').prop('disabled', true).text('Preparing your application…');
    });

    $('#print-application').on('click', function () {
        window.print();
    });

    $('.error-summary').trigger('focus');
});
