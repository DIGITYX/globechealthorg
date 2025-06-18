<script>
    $(document).ready(function() {
        $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();

        function studentapplicationBody(StudentListLi, StudentListViewForm) {
            $(StudentListLi).on('click', function() {
                $(StudentListViewForm).siblings().hide();
                $(StudentListViewForm).show();
            });
        }

        studentapplicationBody('.online-application-view-data .list-group .personal-details-li', '.online-application-view-data .personal-details-form');
        studentapplicationBody('.online-application-view-data .list-group .academic-details-li', '.online-application-view-data .academic-details-form');
        studentapplicationBody('.online-application-view-data .list-group .payment-details-li', '.online-application-view-data .payment-details-form');
    });
</script>