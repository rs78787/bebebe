document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        document.querySelectorAll('.alert.alert-dismissible').forEach(function (el) {
            var alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        });
    }, 5000);

    document.querySelectorAll('.js-delete').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!confirm('Удалить запись? Действие необратимо.')) {
                e.preventDefault();
            }
        });
    });
});