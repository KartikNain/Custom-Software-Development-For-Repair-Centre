<!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('public/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('public/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('public/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('public/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="public/dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="public/dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="public/dist/js/custom.min.js"></script>
    <!--This page JavaScript -->
    <!-- <script src="dist/js/pages/dashboards/dashboard1.js"></script> -->
    <!-- Charts js Files -->
    <script src="{{ asset('public/libs/flot/excanvas.js') }}"></script>
    <script src="{{ asset('public/libs/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('public/libs/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('public/libs/flot/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('public/libs/flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('public/libs/flot/jquery.flot.crosshair.js') }}"></script>
    <script src="{{ asset('public/libs/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('public/dist/js/pages/chart/chart-page-init.js') }}"></script>


    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Download pdf cdns -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
        

<script type="text/javascript">
    
    // add selected class on active menus
        function SidebarMenuActive() {
          let id = $('.container-fluid').attr('id')?.toLowerCase();
            if (!id) return;
            
            // reset
            $('.sidebar-nav li').removeClass('selected');
            $('.sidebar-nav a').removeClass('active');
            $('.first-level').hide();
            
            // activate match
            $('.sidebar-nav li').each(function () {
                let menuId = ($(this).attr('id') || "").toLowerCase();
            
                if (menuId === id) {
                    $(this).addClass('selected');
                    $(this).children('a').addClass('active');
            
                    // show submenu + highlight parent
                    $(this).parents('ul.first-level').show();
                    $(this).parents('li.sidebar-item').addClass('selected');
                    $(this).parents('li.sidebar-item').children('a').find('i').removeClass('mdi-chevron-down').addClass('mdi-chevron-up');
                }
            });
        
            // 2. Navbar
            $('.navbar-nav .dropdown-menu .dropdown-item').each(function () {
                let menuId = $(this).attr('id')?.toLowerCase() || "";
                if (menuId === id) {
                    $(this).addClass('active-item');
                    
                } else {
                    $(this).removeClass('active-item');
                }
            });
        }
        
        // --- Click handler for instant active update ---
        $('.sidebar-nav li a, .navbar-nav .dropdown-menu .dropdown-item').on('click', function() {
            let menuId = $(this).attr('id') || $(this).closest('li').attr('id');
            if (!menuId) return;
        
            $('.sidebar-nav li, .sidebar-nav li a').removeClass('selected active');
            $('.navbar-nav .dropdown-item').removeClass('active-item');
        
            // Sidebar select
            let sidebarItem = $('.sidebar-nav li#' + menuId);
            if (sidebarItem.length) {
                sidebarItem.addClass('selected');
                sidebarItem.find('a').addClass('selected');
                sidebarItem.parents('ul').show();
                sidebarItem.parents('li').addClass('selected');
            }
        
            // Navbar select
            let navbarItem = $('.navbar-nav .dropdown-item#' + menuId);
            if (navbarItem.length) {
                navbarItem.addClass('active-item');
            }
        });
        // end 
        
        //datatable for customerlist
       function initListDataTable() {
    
            if ($.fn.DataTable.isDataTable('.listDataTable, .emailsDataTable')) {
                $('.listDataTable, .emailsDataTable').DataTable().destroy();
            }
        
            $('.listDataTable, .emailsDataTable, #locationTargetEmailsTable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                searching: true,
                ordering: true,
                responsive: true,
                retrieve: false,
                destroy: true,
                autoWidth: false,
                columnDefs: [
                    { targets: 0, type: 'num' }
                ],
        
                // THIS IS THE FIX
                initComplete: function () {
                    $(this.api().table().container())
                        .closest('.dataTables_wrapper')
                        .removeClass('d-none');
                }
            });
            
            if (window.location.pathname === "/repairService/depots") {
                $(".dataTables_wrapper").removeClass('d-none');
            }
            
            if (window.location.pathname === "/repairService/erpagEmails/salesOrder_emails" || window.location.pathname === "/repairService/xeroLocationTargets/locationTargetEmails") {
                $(".dataTables_wrapper").removeClass('d-none');
                $('.preloader').hide();
            }
            
            
        }
    
        //end
        
        
        
        
        function loadLocations() {

            $.ajax({
                url: "{{ route('xeroLocationTargets.list') }}",
                type: "GET",
                success: function (res) {
        
                    let rows = '';
        
                    if (res.data.length > 0) {
        
                        $.each(res.data, function (index, item) {
        
                            let accountCodes = '-';
        
                            if (item.account_code) {
                                try {
                                    accountCodes = JSON.parse(item.account_code).join(', ');
                                } catch (e) {
                                    accountCodes = item.account_code;
                                }
                            }
        
                            rows += `
                                <tr data-id="${item.id}">
                                    <td>${index + 1}</td>
                                    <td class="location">${item.location}</td>
                                    <td class="target">£ ${item.target}</td>
                                    <td class="account_code">${accountCodes}</td>
                                    <td>
                                        <button class="targetLocation-edit btn btn-sm btn-success">Edit</button>
                                        <button class="targetLocation-delete btn btn-sm btn-danger">Delete</button>
                                    </td>
                                </tr>
                            `;
                        });
        
                    } else {
                        $('#locationTableBody').html(`
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No locations found
                                </td>
                            </tr>
                        `);
                    }
        
                    $('#locationTableBody').html(rows);
        
                    // destroy if already initialized
                    if ($.fn.DataTable.isDataTable('#locationTable')) {
                        $('#locationTable').DataTable().destroy();
                    }
        
                    // initialize DataTable
                    $('#locationTable').DataTable({
                        responsive: true,
                        pageLength: 10,
                        lengthMenu: [5, 10, 25, 50, 100],
                        autoWidth: false,
                        columnDefs: [
                            { targets: 0, orderable: false } // optional
                        ]
                    });
                }
            });
        }
        
        
        
        
        // add search filter in customerRecords
        function applyCustomerFilters(){
            $('#customerSearch').on('keyup', function () {
                let searchText = $(this).val().toLowerCase();
                $('[class="customerRecord"]').each(function () {  
                    let customerName = $(this).find('.client_name').text().toLowerCase();
                    
                    if (customerName.includes(searchText)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
            // Select dropdown functionality
            $('#clientNameFilter').on('change', function () {
                let selectedClient = $(this).val().toLowerCase();
                
                $('[class="customerRecord"]').each(function () {  
                    let customerName = $(this).find('.client_name').text().toLowerCase();
                    
                    if (selectedClient === '' || customerName === selectedClient) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        }
        
        
        
        let AddItemModalInstance;
        function initAddItemModal() {
            const modalEl = document.getElementById("AddItemModal");
            if (modalEl) {
                AddItemModalInstance = new bootstrap.Modal(modalEl);
            }
        }
            
    $(document).ready(function() {
    
    
        $(".customerRecord .dataTables_wrapper").addClass('d-none');
        initAddItemModal();
         
        SidebarMenuActive();
        
        initListDataTable();
        
        loadLocations();
        
        
        // Change only icon class on parent menu click
        
        let originalContent = $('.container-fluid').html();
        
        
        $(window).on('load', function () {

            $('.customerRecord').each(function () {
        
                let wrapper = $(this).find('.dataTables_wrapper');
        
                if (wrapper.length === 0) {
                    wrapper = $(this).find('table.clientItems');
                }
        
                wrapper.addClass('d-none'); // force close
                $(this).find('.toggle-icon').html('▼');
        
            });
        
        });
        
        
        
        // login users
        $('#loginUser').on('submit', function(event) {
            event.preventDefault();
        
            $.ajax({
                type: 'POST',
                url: "{{ route('user-login') }}",
                data: $(this).serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
        
                    if (response.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = "{{ url('/') }}";
                        });
        
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Something went wrong'
                        });
                    }
                },
        
                error: function(xhr) {
        
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let msg = '';
        
                        $.each(errors, function(key, value) {
                            msg += value + '\n';
                        });
        
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validation Error',
                            text: msg
                        });
        
                    } else if (xhr.status === 404 || xhr.status === 401) {
        
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed',
                            text: xhr.responseJSON.message
                        });
        
                    } else {
        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong. Please try again.'
                        });
                    }
                }
            });
        });


        //logout users
        $('#logoutBtn').click(function(e) {
            e.preventDefault();
            // if (confirm('Are you sure you want to logout?')) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('user-logout') }}",
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.status) {
                            window.location.href = "{{url('/login')}}";
                        } else {
                            alert('Logout failed, please try again.');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong. Please try again.');
                    }
                });
            // }
        });


        // register new user
        $('#register').on('submit', function(event) {
            event.preventDefault();
        
            $.ajax({
                type: 'POST',
                url: "{{ route('user-register') }}",
                data: $(this).serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
        
                success: function(response) {
        
                    if (response.status) {
        
                        Swal.fire({
                            icon: 'success',
                            title: 'Registration Successful',
                            text: response.message || 'User registered successfully!',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = "{{ url('/') }}";
                        });
        
                    } else {
        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Something went wrong, please try again.'
                        });
        
                    }
                },
        
                error: function(xhr) {
        
                    if (xhr.status === 422) {
        
                        let errors = xhr.responseJSON.errors;
                        let msg = '';
        
                        $.each(errors, function(key, value) {
                            msg += value + '\n';
                        });
        
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validation Error',
                            text: msg
                        });
        
                    } else {
        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Unexpected error occurred.'
                        });
        
                    }
                }
            });
        });
        
        
        $("#r-login").click(function(){
           window.location.href = "{{ url('/login') }}";
        });
        
        
        // get menu content
        
        function initDataTable() {
            
            if ($.fn.DataTable.isDataTable('#itemsTable')) {
                $('#itemsTable').DataTable().clear().destroy();
            }
            
            $('#itemsTable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                searching: true,
                ordering: true,
                responsive: true,
                retrieve: false,
                destroy: true,
                columnDefs: [
                    { targets: 0, type: 'num' }
                ],
                 responsive: true,
                autoWidth: false
            });

        }
        
        function getItemTable(){
            var url = "{{ route('items.list') }}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                  $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({
                        path: url
                    }, '', url);
                    
                    initDataTable();
                },
                error: function() {
                    $('.container-fluid').html('<p>Error loading content.</p>');
                },
                complete: function() {
                    $("#loader").hide();
                    initAddItemModal();
                }
            });
        }

        initDataTable();
        $(document).on('click', '#ListItem', function(e) {
            e.preventDefault();
            $("#loader").show();
            var url = "{{ route('items.list') }}";
            getItemTable();
        });
        
        $("#Dashboard").click(function(e){
            e.preventDefault();
            $("#loader").show();
            // console.log("{{route('home')}}")
            let url = "{{route('home')}}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {   
                    $('.container-fluid')[0].outerHTML = 
                        $(response).find('.container-fluid')[0].outerHTML;
                    // $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        // display the checkbox for select listitem
        $('.container-fluid').on('click', '#selectItem', function() {
            $('td .selectItem').removeClass('d-none');
        });
        
        
        // fetch ItemList table data on list item menu click
        
        
        // post Itemlist table data 
        const userId = {{ auth()->id() ?? 'null' }};

        $('.container-fluid').on('click', '#addItem', function() {
            let selectedData = [];

            // Loop through each row in the tbody
            $('#ItemsTbody tr').each(function() {
                const checkbox = $(this).find('.selectItem');
                if (checkbox.is(':checked')) {
                    const rowData = {
                        description: $(this).find('td:eq(1)').text().trim(),
                        code: $(this).find('td:eq(2)').text().trim(),
                        price: $(this).find('td:eq(3)').text().trim(),
                        user_id: userId,
                    };
                    selectedData.push(rowData);
                }
            });
            
            if (selectedData.length > 0) {
                //console.log(selectedData);
                $.ajax({
                    url: "{{ route('save.selected.rows') }}",
                    type: "POST",
                    data: { selectedData: selectedData },
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                     if (response.status === 'success') {
                        //alert(response.message);
                        $('#addItemResponse').text(response.message).fadeIn();
                       
                        setTimeout(function() {
                            $('#addItemResponse').fadeOut();
                        }, 5000);
                     }
                    }
                });
                        
            } else {
                alert("No row selected!");
            }

        });
        
        
        
        // scrap item list
        $(document).on('click', '#ScrapList', function(e) {
            e.preventDefault();
            $("#loader").show();
            $.ajax({
                url: "{{ route('scrapItem.list') }}",
                type: 'GET',
                success: function(response) {
                    // just inject response without filtering
                    $('.container-fluid').html($(response).find('.container-fluid').html());
        
                    window.history.pushState({path: "{{ route('scrapItem.list') }}"}, '', "{{ route('scrapItem.list') }}");
        
                    initDataTable();
                },
                error: function() {
                    $('.container-fluid').html('<p>Error loading content.</p>');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });

        
        // load edit profile page
        $(document).on('click', '#profile', function(e){
            e.preventDefault();
            $("#loader").show();
            var url = "{{ route('editProfile') }}";
            $.ajax({
                url:url,
                type: 'GET',
                success: function(response) {
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({ path: url }, '', url);
                },
                error: function() {
                    $('.container-fluid').html('<p>Error loading content.</p>');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        //profile data field edit
        $(document).on('click', '.editProfile', function() {
            $(this).closest('.mb-3').find('input').removeAttr('readonly').focus();
            $("#saveChange").removeClass('d-none');
        });

        // edit profile
        $(document).on('submit', '#profileForm', function(e) {
            e.preventDefault();
        
            $.ajax({
                type: 'POST',
                url: "{{ route('editProfileData') }}",
                data: $(this).serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                   $('#changeResponse').text(response.message).fadeIn();
                   
                   
                    setTimeout(function() {
                        $('#changeResponse').fadeOut();
                    }, 5000);
                
                    $('#profileForm input').prop('readonly', true);
                    $('#saveChange').addClass('d-none');
                    
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let msg = '';
                        $.each(errors, function(key, value) {
                            msg += value + '\n';
                        });
                        alert(msg);
                    } else {
                        alert('Unexpected error occurred. Check console.');
                    }
                }
            });
        });
        
        
        // load users list page 
        $(document).on('click', '#userList', function(e){
            e.preventDefault();
            $.ajax({
                url:" {{ route('usersList') }}",
                type: 'GET',
                success: function(response) {
                    $('.container-fluid').html(response);
                },
            });
        });
        
        $(document).on('change', '.tagStatus', function(){
            var tag_status = $(this).val();
            console.log(typeof(tag_status))
            var id = $(this).data('id');
            $.ajax({
                type:'POST',
                url: "{{ route('TagStatus') }}",
                data:{
                    tag_status: tag_status,
                    id : id
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response){
                    console.log(response);
                }
            });
        });
        
        
        //Load Add Repair Items Page
        $(document).on('click', '#AddItem', function(e) {
            e.preventDefault();
            $.get("{{ route('AddRepairItem') }}", function(response) {
                $('#loadModel').html(response);
                $('#exampleModal').modal('show');
            });
        });
        
        // load Uploade customer Item list page
        $(document).on('click', '#CustomerItemList', function(e) {
            e.preventDefault();
            $("#loader").show();
            let url = "{{ route('Jobs') }}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {   
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                    initListDataTable();
                    $(".dataTables_wrapper").addClass('d-none');
                    
                    applyCustomerFilters();
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        // $(document).on('submit', '#customerListItem', function(e) {
        //     e.preventDefault();
        //     var formData = new FormData(this);
        //     $.ajax({
        //         type: 'POST',
        //         url: "{{ route('uploadeItemList') }}",
        //         data: formData,
        //         contentType: false,
        //         processData: false,
        //         dataType: 'json',
        //         headers: {
        //             'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //         },
        //         success: function(response) {
        //             console.log(response.message);
        //             alert("Uploaded items successfully!");
        //         },
        //     });
        // });
        $(document).on('submit', '#customerListItem', function (e) {
            e.preventDefault();
        
            let form = this;
            let formData = new FormData(form);
        
            // Confirm before upload
            Swal.fire({
                title: "Upload Items?",
                text: "Do you want to upload this item list?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, upload!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    // Show loading
                    Swal.fire({
                        title: "Uploading...",
                        text: "Please wait while items are being uploaded.",
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('uploadeItemList') }}",
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function (response) {

                            let message = response.message || "Items uploaded successfully.";
                        
                            if (response.duplicates > 0) {
                                message += `\n\n${response.duplicates} duplicate item(s) were skipped.`;
                            }
                        
                            Swal.fire({
                                icon: "success",
                                title: "Upload Completed!",
                                text: message,
                                confirmButtonText: "OK"
                            });
                        
                            form.reset();
                            getItemTable();
                        },
                        error: function (xhr) {
        
                            Swal.fire({
                                icon: "error",
                                title: "Upload Failed",
                                text: "Something went wrong while uploading items. Please try again."
                            });
                        }
                    });
                }
            });
        });

    
        //display item list click on client name
        
       $(document).on("click", ".client_name, .toggle-icon", function() {

            let customerRecord = $(this).closest('.customerRecord');
            $('.customerRecord').not(customerRecord).each(function () {
                let otherWrapper = $(this).find('.dataTables_wrapper');
        
                if (otherWrapper.length === 0) {
                    otherWrapper = $(this).find('table.clientItems');
                }
        
                otherWrapper.addClass('d-none');
                $(this).find('.toggle-icon').html('▼');
            });
        
            let wrapper = customerRecord.find('.dataTables_wrapper');
        
            if (wrapper.length === 0) {
                wrapper = customerRecord.find('table.clientItems');
            }
        
            wrapper.toggleClass("d-none");
        
            // icon toggle
            let icon = customerRecord.find(".toggle-icon");
            icon.html(icon.html() === '▼' ? '▲' : '▼');
        });

    
          $(document).on('change', '.ItemtagStatus', function() {
            var tag_status = $(this).val();
            var id = $(this).data('id');
            var code = $(this).data('code'); // <-- new
            $.ajax({
                type: 'POST',
                url: "{{ route('ItemTagStatus') }}",
                data: {
                    tag_status: tag_status,
                    id: id,
                    code: code
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response);
                }
            });
        });
        
        
        //send mail to customer
        $(document).on('click', '.sendMailBtn', function(e) {
            e.preventDefault();

            var customerEmail = $(this).val();
            var customerName = $(this).data('name');
            
            var table = $(this).closest('table.clientItems');
            var dt = table.DataTable(); // get DataTable instance
            var data = [];

            // collect ALL rows (all pages)
            dt.rows({
                search: "applied"
            }).every(function() {
                var node = this.node();

                // skip total row
                if ($(node).hasClass("no-sort-row")) return;

                data.push({
                    description: $(node).find('td:eq(1)').text().trim(),
                    code: $(node).find('td:eq(2)').text().trim(),
                    price: $(node).find('td:eq(3)').text().trim(),
                    tag_status: $(node).find('td:eq(4) select').val() ?? $(node).find('td:eq(4)').text().trim(),
                    descount_price: $(node).find('td:eq(5)').text().trim(),
                    quantity : $(node).find('td:eq(6)').text().trim(),
                });
            });

            // SweetAlert confirmation
            Swal.fire({
                title: "Send Mail?",
                text: "Do you want to send this mail to " + customerEmail + "?",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, send it!"
            }).then((result) => {
                if (result.isConfirmed) {

                    Swal.fire({
                        title: "Sending...",
                        text: "Please wait while we send the mail.",
                        icon: "info",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // AJAX request
                    $.ajax({
                        type: "POST",
                        url: "{{ route('sendMail') }}",
                        data: {
                            data: data,
                            customerName: customerName,
                            customerEmail: customerEmail,
                        },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Mail Sent!",
                                text: "Mail has been sent successfully.",
                                icon: "success"
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went wrong while sending the mail.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        
        
        $(document).on('submit', '#UploadCustomers', function(e) {
            e.preventDefault();
        
            var formData = new FormData(this);
        
            Swal.fire({
                title: "Upload Customers?",
                text: "Are you sure you want to upload this Excel file?",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, upload it!"
            }).then((result) => {
                if (result.isConfirmed) {
        
                    // Show loading alert
                    Swal.fire({
                        title: "Uploading...",
                        text: "Please wait while we process your file.",
                        icon: "info",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    // Perform AJAX upload
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('excel.import') }}",
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Upload Successful!",
                                text: response.success || "Your file has been uploaded successfully.",
                                icon: "success"
                            });
                            console.log(response.headers +" and "+ response.data +" and "+ response.Journal_number);
                            loadSpeedyUploadJobs();
                        },
                        error: function(xhr) {
                            let message = "Something went wrong while uploading.";
                            // Duplicate PU number error from backend
                            if (xhr.status === 422 && xhr.responseJSON?.message) {
                                message = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                title: "Error!",
                                text: message,
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });


        $(document).on('click', '.sidebar-item', function(){
            $('.sidebar-item').removeClass('selected');
            $(this).addClass('selected');
        }); 
        
        
        $(document).on('click', '.sidebar-nav .sidebar-item > a', function () {

            // work only for menus having submenu
            if ($(this).siblings('.first-level').length) {
        
                let icon = $(this).find('.toggle-icon');
        
                if (icon.hasClass('mdi-chevron-up')) {
        
                    icon.removeClass('mdi-chevron-up')
                        .addClass('mdi-chevron-down');
        
                } else {
        
                    icon.removeClass('mdi-chevron-down')
                        .addClass('mdi-chevron-up');
                }
            }
        });
        
        
        applyCustomerFilters();
        
        
        
        // Add Item list for customer by admin
        
        // $(".selectCustomerItem").hide();
        // $(document).on('click', '#selectAndAdd', function () {

        //     let btn = $(this);
        //     let checkboxes = $(".selectCustomerItem");
        //     let card = $(".selectedItemsCard");
        
        //     if (checkboxes.hasClass("d-none")) {
        
        //         // ---------- SHOW CHECKBOXES ----------
        //         checkboxes.removeClass("d-none").prop("disabled", false);
        //         checkboxes.css("pointer-events", "auto");
        
        //         // button text -> cancel
        //         btn.text("Cancel");
        //         btn.addClass("btn-danger");
        
        //         // show selected items card
        //         card.removeClass("d-none");
        
        //     } else {
        
        //         // ---------- HIDE CHECKBOXES ----------
        //         checkboxes.addClass("d-none").prop("disabled", true);
        //         checkboxes.css("pointer-events", "none");
        
        //         // button text -> add
        //         btn.text("AddRepairList");
        //         btn.removeClass("btn-danger");
        
        //         // hide selected items card
        //         card.addClass("d-none");
        //     }
        // });
        
        
        window.isCheckboxVisible = false;
        $(document).on('click', '#selectAndAdd', function () {
        
            let btn = $(this);
            let checkboxes = $(".selectCustomerItem");
            let card = $(".selectedItemsCard");
        
            if (!isCheckboxVisible) {
        
                isCheckboxVisible = true;
        
                // ---------- SHOW CHECKBOXES ----------
                checkboxes.removeClass("d-none").prop("disabled", false);
                checkboxes.css("pointer-events", "auto");
        
                btn.text("Cancel").addClass("btn-danger");
                // card.removeClass("d-none");
        
            } else {
        
                isCheckboxVisible = false;
        
                // ---------- HIDE CHECKBOXES ----------
                checkboxes.addClass("d-none").prop("disabled", true);
                checkboxes.css("pointer-events", "none");
        
                btn.text("AddRepairList").removeClass("btn-danger");
                card.addClass("d-none");
            }
        });
        
        $(document).on("change", ".selectCustomerItem", function () {

            if ($(".selectCustomerItem:checked").length > 0) {
                $(".selectedItemsCard").removeClass("d-none");
            } else {
                $(".selectedItemsCard").addClass("d-none");
            }
        
        });
        
        
        $(document).on('draw.dt', '#itemsTable', function () {

            let checkboxes = $(".selectCustomerItem");
        
            if (window.isCheckboxVisible) {
                checkboxes.removeClass("d-none")
                          .prop("disabled", false)
                          .css("pointer-events", "auto");
            } else {
                checkboxes.addClass("d-none")
                          .prop("disabled", true)
                          .css("pointer-events", "none");
            }
        });


        
        

        $(document).on("mousedown click", ".selectCustomerItem", function (e) {
            e.stopImmediatePropagation();
        });

        $(document).on("click mousedown", ".container-fluid, .card, .row, table, tr, td", function (e) {
            if ($(e.target).hasClass("selectCustomerItem")) return;
            e.stopImmediatePropagation();
        });

        $(document).on("change", ".selectCustomerItem", function () {

            let row = $(this).closest("tr");
            let id = row.find("td:nth-child(1)").text().trim();

            if (this.checked) {

                let description = row.find("td:nth-child(2)").text().trim();
                let itemcode = row.find("td:nth-child(3)").text().trim();
                let price = row.find("td:nth-child(4)").text().trim();
                let tagStatus = row.find("td:nth-child(5) select").val();

                let newRow = `
                    <tr id="selected_${id}">
                        <td>${id}</td>
                        <td>${description}</td>
                        <td>${itemcode}</td>
                        <td>  <input type="number" id="itemQuantity" class="form-control qty-input" min="0" style="width:70px; height:32px; padding:2px 6px; font-size:14px;"> </td>
                        <td>${price}</td>
                        <td>${tagStatus}</td>
                    </tr>
                `;

                $("#selectedItemsTable tbody").append(newRow);

            } else {
                $("#selected_" + id).remove();
            }
        });

        // submit customer item list form by admin

        $(document).on("submit", "#customerListForrm", function (e) {
            e.preventDefault();

            let name = $("#uploadName").val().trim();
            let email = $("#uploadEmail").val().trim();
            let journal_number = $("#uploadJournal_nu").val().trim();
            let pu_number = $("#puNumber").val().trim();
            let address = $("#uploadAddress").val().trim();

            if (name === "" || email === "" || journal_number === "" || address === "" || pu_number === "") { 
                Swal.fire("Required!", "All fields are required!", "warning");
                return;
            }

            let selectedItems = [];

            $("#selectedItemsTable tbody tr").each(function () {
                let row = $(this);

                let item = {
                    id: row.find("td:nth-child(1)").text().trim(),
                    description: row.find("td:nth-child(2)").text().trim(),
                    itemCode: row.find("td:nth-child(3)").text().trim(),
                    quantity: row.find("td:nth-child(4) input").val().trim(),
                    price: row.find("td:nth-child(5)").text().trim(),
                    tag_status: row.find("td:nth-child(6)").text().trim()
                };

                selectedItems.push(item);
            });

            let finalData = {
                name: name,
                email: email,
                journal_number: journal_number,
                pu_number: pu_number,
                address: address,
                items: selectedItems
            };
            console.log(finalData);
            //SweetAlert confirmation
            Swal.fire({
                title: "Upload Item List?",
                text: "Do you want to upload this list for " + name + "?",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Upload!"
            }).then((result) => {

                if (result.isConfirmed) {

                    // Loading screen
                    Swal.fire({
                        title: "Uploading...",
                        text: "Please wait while we upload your data.",
                        icon: "info",
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // AJAX POST
                    $.ajax({
                        url: "{{ route('addCustomersItem') }}",
                        type: "POST",
                        contentType: "application/json",
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        data: JSON.stringify(finalData),

                        success: function(response) {
                            Swal.fire({
                                title: "Success!",
                                text: "Items uploaded successfully!",
                                icon: "success"
                            });

                            // RESET form (optional)
                            $("#customerListForrm")[0].reset();
                            $("#selectedItemsTable tbody").empty();
                        },

                        error: function(xhr) {
                            let message = "Something went wrong while uploading.";
                            // Duplicate PU number error from backend
                            if (xhr.status === 422 && xhr.responseJSON?.message) {
                                message = xhr.responseJSON.message;
                            }
                        
                            Swal.fire({
                                title: "Error!",
                                text: message,
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
        
        $(document).on("change", "#uploadEmail", function () {
            let selectedOption = $(this).find("option:selected");
        
            let name = selectedOption.data("name");
            let address = selectedOption.data("address");
        
            $("#uploadName").val(name || "");
            $("#uploadAddress").val(address || "");
        });
        
        // load addUsers page 
        $(document).on('click', '#addUser', function(e) {
            e.preventDefault();
            
            $("#loader").show();
            var url = "{{ route('addUser') }}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    
                    window.history.pushState({ path: url }, '', url);
                },
                error: function() {
                    $('.container-fluid').html('<p>Error loading content.</p>');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        $(document).on('submit', '#addUserForm', function(event) {
            event.preventDefault();
        
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to create this user?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, create user!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with AJAX submission
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('submitUsers') }}",
                        data: $(this).serialize(),
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: 'User created successfully.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
        
                                // Reset form
                                $('#addUserForm')[0].reset();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Something went wrong!'
                                });
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                let msg = '';
        
                                $.each(errors, function(key, value) {
                                    msg += value[0] + '<br>';
                                });
        
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Validation Error',
                                    html: msg
                                });
        
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error',
                                    text: 'Unexpected error occurred!'
                                });
                            }
                        }
                    });
                }
                // If canceled, do nothing
            });
        });
        
        // get usersList
        $(document).on('click', '#customers_List', function(e) {
            e.preventDefault();
            $("#loader").show();
            var url = "{{ route('CustomersList') }}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({ path: url }, '', url);
                },
                error: function() {
                    $('#mainContent').html('<p>Error loading content.</p>');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        
        // Customers Update and delete by admin
        
        $(document).on('click', '.customer-edit-btn', function () {
            let row = $(this).closest('tr');
        
            $(this)
                .text('Update')
                .removeClass('customer-edit-btn btn-success')
                .addClass('customers-update-btn btn-primary');
        
            row.find('.name, .email, .address').each(function () {
                let text = $(this).text();
                $(this).html('<input type="text" class="form-control" value="' + text + '">');
            });
        });

        
        // -------------------- UPDATE ROW --------------------
        
        $(document).on('click', '.customers-update-btn', function () {
        
            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let name = row.find('.name input').val();
            let email = row.find('.email input').val();
            let address = row.find('.address input').val();
        
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this customer?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('updateCustomer') }}",
                        type: "POST",
                        data: {
                            id: id,
                            name: name,
                            email: email,
                            address: address,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
        
                            // Replace input back to normal text
                            row.find('.name').text(name);
                            row.find('.email').text(email);
                            row.find('.address').text(address);
        
                            // Switch button back to Edit
                            row.find('.customers-update-btn')
                                .text('Edit')
                                .removeClass('customers-update-btn btn-primary')
                                .addClass('customer-edit-btn btn-success');
        
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: 'Customer updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });
        
        
        // Delete Customers row By admin
        
        $(document).on('click', '.customer-delete-btn', function () {
            let row = $(this).closest('tr');
            let id = row.data('id');
        
            // Confirm delete
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to Delete this customer?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('deleteCustomer') }}",
                        type: "POST",
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Customer delete successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            row.remove();
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });

        
        
        // Add List Items 
        
        $(document).on('submit', '#AddItemForm', function(event){
            event.preventDefault();
        
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to add this item?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, Add it",
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        type:"POST",
                        url:"{{ route('AddItemInList') }}",
                        data:$(this).serialize(),
                        dataType: 'json',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        
                        success: function(response){
                            if(response.success === false){
                                Swal.fire({
                                    icon: "error",
                                    title: "Duplicate Entry!",
                                    text: response.message
                                });
                                return;
                            }
                        
                            Swal.fire({
                                icon: "success",
                                title: "Saved!",
                                text: response.message
                            });
                        
                            $('#AddItemModal').modal('hide');
                            $('.modal-backdrop').remove();
                            $('body').removeClass('modal-open');
                            getItemTable();
                        },
                    
                        error: function(xhr){
                        
                            if(xhr.status === 422 && xhr.responseJSON.message){
                                Swal.fire({
                                    icon: "error",
                                    title: "Duplicate Entry!",
                                    text: xhr.responseJSON.message
                                });
                                return;
                            }
                        
                            let err = xhr.responseJSON?.errors;
                            let html = "";
                        
                            if (err) {
                                $.each(err, (k,v) => html += `<div>${v}</div>`);
                            } else {
                                html = "Something went wrong!";
                            }
                        
                            $("#AddItemErrors").html(html).show();
                        }
        
                    });
                }
            });
        });
        
        
        
        // Update List item on click edit button
        
        $(document).on('click', '.list-item-edit', function () {
            let row = $(this).closest('tr');
        
            $(this)
                .text('Update')
                .removeClass('list-item-edit btn btn-success')
                .addClass('list-item-update btn btn-primary');
        
            row.find('.description, .price, .itemCode').each(function () {
                let text = $(this).text();
                $(this).html('<input type="text" class="form-control" value="' + text + '">');
            });
        });
        
        // -------------------- UPDATE ROW --------------------
        
        $(document).on('click', '.list-item-update', function () {
        
            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let description = row.find('.description input').val();
            let price = row.find('.price input').val();
            let itemCode = row.find('.itemCode input').val();
        
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this item?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('updateItem') }}",
                        type: "POST",
                        data: {
                            id: id,
                            description: description,
                            price: price,
                            itemCode: itemCode,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            
                            // Replace input back to normal text
                            row.find('.description').text(description);
                            row.find('.price').text(price);
                            row.find('.itemCode').text(itemCode);
                            
                            // Switch button back to Edit
                            row.find('.list-item-update')
                                .text('Edit')
                                .removeClass('list-item-update btn-primary')
                                .addClass('list-item-edit btn-success');
        
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: 'Item updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });
        
        
        // Delete Items row By admin
        
        $(document).on('click', '.list-item-delete', function () {
            let row = $(this).closest('tr');
            let id = row.data('id');
        
            // Confirm delete
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to Delete this item?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('deleteItem') }}",
                        type: "POST",
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Item delete successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            row.remove();
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });

        // loade Model on click
       
        // $(document).on("click", "#AddItemInList", function () {
        //     AddItemModalInstance.show();
        // });
        // $(document).on("click", "#closeAddItem", function () {
        //     AddItemModalInstance.hide();
        // });


        // display submenu 
        
        $(document).on('click', '.sidebar-item > .sidebar-link', function(e) {
            e.preventDefault();
            var submenu = $(this).next('ul');
            submenu.slideToggle(300);
        });


        // display addDepots page
        
        //initListDataTable();
        
        $(document).on('click', '#addDepot', function(e) {
            e.preventDefault();
            $("#loader").show();
            let url = "{{ route('depots') }}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                    initListDataTable();
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        // FUNCTION TO GET DEPOT LISt
       
        
        // Uploade Depot List 
        
        function loadDepot() {
            let url = "{{ route('depots') }}";
        
            $("#loader").show();
        
            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    $('.container-fluid').html(
                        $(response).find('.container-fluid').html()
                    );
                    initListDataTable();
                    $(".dataTables_wrapper").removeClass('d-none');
                },
                complete: function () {
                    $("#loader").hide();
                }
            });
        }
        
        $(document).on('submit', '#depotList', function (e) {
            e.preventDefault();
        
            let form = this;
            let formData = new FormData(form);
        
            Swal.fire({
                title: 'Upload Depot List?',
                text: 'Are you sure you want to upload this file?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, upload',
                cancelButtonText: 'Cancel'
            }).then((result) => {
        
                if (!result.isConfirmed) return;
        
                Swal.fire({
                    title: 'Uploading...',
                    text: 'Please wait...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
        
                $.ajax({
                    type: 'POST',
                    url: "{{ route('uploadedepotList') }}",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (response) {
        
                        let message = response.message;
        
                        //Add duplicate info (TEXT ONLY)
                        if (response.duplicate_count > 0) {
                            message += `\n\n${response.duplicate_count} duplicate entr${response.duplicate_count > 1 ? 'ies were' : 'y was'} skipped.`;
                        }
        
                        Swal.fire({
                            icon: response.duplicate_count > 0 ? 'warning' : 'success',
                            title: 'Upload Completed',
                            text: message,
                            showConfirmButton: true
                        });
        
                        form.reset();
                        loadDepot();
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Upload Failed',
                            text: xhr.responseJSON?.message || 'Something went wrong!'
                        });
                    }
                });
            });
        });

        
        // Edit and Delete Depots


        // change "Edit" button on click         
        $(document).on('click', '.depot-edit-btn', function(){
           
            let row = $(this).closest('tr');
        
            $(this)
                .text('Update')
                .removeClass('depot-edit-btn btn-success')
                .addClass('depot-update-btn btn-primary');
        
            row.find('.depot_name, .postCode, .address').each(function () {
                let text = $(this).text();
                $(this).html('<input type="text" class="form-control" value="' + text + '">');
            });
            
        });
        
        
        // Update Depots Data
        
        $(document).on('click', '.depot-update-btn', function () {
        
            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let name = row.find('.depot_name input').val();
            let postCode = row.find('.postCode input').val();
            let address = row.find('.address input').val();
        
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this depot?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('updateDepot') }}",
                        type: "POST",
                        data: {
                            id: id,
                            depot_name: name,
                            post_code: postCode,
                            address: address,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            // Replace input back to normal text
                            row.find('.depot_name').text(name);
                            row.find('.postCode').text(postCode);
                            row.find('.address').text(address);
                            
                            row.find('.depot-update-btn')
                                .text('Edit')
                                .removeClass('depot-update-btn btn-primary')
                                .addClass('depot-edit-btn btn-success');
        
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: 'Depot updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });
        
    
        // Delete Depots 
        
         $(document).on('click', '.depot-delete-btn', function () {
        
            let row = $(this).closest('tr');
            let id = row.data('id');
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to delete this depot?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('deleteDepot') }}",
                        type: "POST",
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Depot deleted successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            row.remove();
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });
        
        
        // Load Speedy Uploade items list section
        
        function checkedLis(){
            
            $('#selectAll').on('change', function () {
                $('.selectItem').prop('checked', $(this).prop('checked'));
            });
        
            // If any body checkbox is unchecked → uncheck header
            $('.selectItem').on('change', function () {
                if (!$(this).prop('checked')) {
                    $('#selectAll').prop('checked', false);
                }
        
                // If all body checkboxes are checked → check header
                if ($('.selectItem:checked').length === $('.selectItem').length) {
                    $('#selectAll').prop('checked', true);
                }
            });
            
        }
        checkedLis();
        
        
        function loadSpeedyUploadJobs() {
            $("#loader").show();
        
            let url = "{{route('SpeedyUploadeJobs')}}";
        
            $.ajax({
                url: url,
                type: 'GET',
                data: {_token: "{{ csrf_token() }}"},
                success: function(response) {   
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                    initListDataTable();
                    $(".dataTables_wrapper").addClass('d-none');
                    checkedLis();
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        }
        
        $("#speedyUploadeJobs").click(function(e){
            e.preventDefault();
            loadSpeedyUploadJobs();
        });
        
        // delete uploaded jobs list from the speedy  user side 
        
        $(document).on('click', '#deleteSelectedJobs', function () {

            let ids = [];
        
            $('.rowCheck:checked').each(function () {
                ids.push($(this).val());
            });
        
            if (ids.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No record selected',
                    text: 'Please select at least one record.'
                });
                return;
            }
        
            Swal.fire({
                title: 'Delete Records?',
                text: 'Selected records will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    $.ajax({
                        url: "{{ route('deleteSpeedyJobs') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            ids: ids
                        },
                        success: function (response) {
        
                            if (response.success) {
        
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
        
                                // Remove full customer record block
                                $('.rowCheck:checked')
                                    .closest('.customerRecord')
                                    .remove();
        
                                $('#selectAll').prop('checked', false);
        
                            } else {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: 'Unable to delete records.'
                                });
                            }
                        },
                        error: function () {
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong.'
                            });
                        }
                    });
                }
            });
        });
    
        
        
        // change "Edit" button on click         
        $(document).on('click', '.scrap-item-edit', function(){
            let row = $(this).closest('tr');
        
            $(this)
                .text('Update')
                .removeClass('scrap-item-edit btn-success')
                .addClass('scrap-update-btn btn-primary');
        
            row.find('.description, .code, .price, .quantity').each(function () {
                let text = $(this).text();
                $(this).html('<input type="text" class="form-control" value="' + text + '">');
            });
            
        });
         // Update Scarp Items
        
        $(document).on('click', '.scrap-update-btn', function () {
        
            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let description = row.find('.description input').val();
            let code = row.find('.code input').val();
            let price = row.find('.price input').val();
            let quantity = row.find('.quantity input').val();
            let original_code = row.find('.code').data('original');
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this scrap?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('scrapUpdate') }}",
                        type: "POST",
                        data: {
                            id: id,
                            original_code: original_code,
                            description: description,
                            code: code,
                            price: price,
                            quantity: quantity,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            
                            row.find('.description').text(description);
                            row.find('.code').text(code);
                            row.find('.price').text(price);
                            row.find('.quantity').text(quantity);
                            
                            row.find('.scrap-update-btn')
                                .text('Edit')
                                .removeClass('scrap-update-btn btn-primary')
                                .addClass('scrap-edit-btn btn-success');
        
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: 'Scrap updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });
        
        $(document).on('click', '.scrap-item-delete', function () {
        
            let row = $(this).closest('tr');
            let id = row.data('id');
            let code = row.find('.code').text();
            // alert(id);
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to delete this depot?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('deleteScrap') }}",
                        type: "POST",
                        data: {
                            id: id,
                            code: code,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Scrap deleted successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            row.remove();
                        },
        
                        error: function (xhr) {
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!',
                                });
                            }
                        }
        
                    });
                }
            });
        });
        
        
        // Download delivery Note 
        $(document).on("click", ".downloadInvoice", async function () {
        
            let clientName = $(this).data("client");
        
            Swal.fire({
                title: "Download Invoice?",
                text: "Do you want to download invoice for: " + clientName + "?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, download!",
                cancelButtonText: "Cancel"
            }).then(async (result) => {
        
                if (!result.isConfirmed) return;
        
                Swal.fire({
                    title: "Processing...",
                    text: "Generating invoice, please wait...",
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
        
                try {
        
                    const jsPDF = window.jspdf.jsPDF;
        
                    const $record = $(this).closest(".customerRecord");
                    const $el = $record.find(".dileveryNote");
        
                    $el.removeClass("d-none");
        
                    const canvas = await html2canvas($el[0], { scale: 2 });
                    const img = canvas.toDataURL("image/png");
        
                    const pdf = new jsPDF('p', 'mm', 'a4');
                    const w = pdf.internal.pageSize.getWidth();
                    const h = canvas.height * w / canvas.width;
        
                    pdf.addImage(img, "PNG", 0, 0, w, h);
                    pdf.save("invoice.pdf");
        
                    $el.addClass("d-none");
        
                    // SUCCESS Message
                    Swal.fire({
                        icon: "success",
                        title: "Invoice Downloaded!",
                        text: "The invoice PDF has been downloaded successfully.",
                        showConfirmButton: true,
                        confirmButtonText: "OK"
                    });
        
                } catch (error) {
        
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "Something went wrong while generating the invoice."
                    });
        
                }
        
            });
        
        });
        
        
        //Generate Invoice
        
        $(document).on("click", ".genrateInvoice", async function () {
            
            let clientName = $(this).data("client");
            let itemId = $(this).data("id");
            
            // Confirm action before generating invoice
            Swal.fire({
                title: "Generate Invoice?",
                text: "Do you want to genrate invoice for: " + clientName + "?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, generate!",
                cancelButtonText: "Cancel"
            }).then(async (result) => {
        
                if (result.isConfirmed) {
        
                    Swal.fire({
                        title: "Processing...",
                        text: "Generating PDF, please wait...",
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    try {
        
                        const jsPDF = window.jspdf.jsPDF;
                        const $record = $(this).closest(".customerRecord");
                        const $el = $record.find(".dileveryNote");
        
                        $el.removeClass("d-none");
        
                        const canvas = await html2canvas($el[0], { scale: 2 });
                        const img = canvas.toDataURL("image/png");
        
                        const pdf = new jsPDF('p', 'mm', 'a4');
                        const w = pdf.internal.pageSize.getWidth();
                        const h = canvas.height * w / canvas.width;
        
                        pdf.addImage(img, "PNG", 0, 0, w, h);
                        // pdf.save("invoice.pdf");
        
                        // Convert to blob for upload
                        const pdfBlob = pdf.output("blob");
        
                        let formData = new FormData();
                        formData.append("invoice", pdfBlob, "invoice.pdf");
                        formData.append("client_name", clientName);
                        formData.append("itemId", itemId);
        
                        // Upload to server
                        $.ajax({
                            url: "{{route('saveInvoice')}}",
                            type: "POST",
                            data: formData,
                            contentType: false,
                            processData: false,
                            headers: {
                                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                            },
                            success: function (response) {
        
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Invoice Saved!',
                                    text: 'Invoice was generated and uploaded successfully.',
                                    timer: 1800,
                                    showConfirmButton: false
                                });
        
                            },
                            error: function () {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Upload Failed',
                                    text: 'Unable to upload invoice. Try again!'
                                });
        
                            }
                        });
        
                        $el.addClass("d-none");
        
                    } catch (error) {
        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong while generating the invoice.'
                        });
                    }
                }
            });
        });


        
        // Load Invoices page 
        
        $(document).on('click', '#invoices', function(e){
            e.preventDefault();
            $("#loader").show();
            let url = "{{route('invoices')}}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {   
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        
        // invoices checkbox selected functionalilty
        
        $(document).on('change', '#checkAllInvoices', function () {
            $('.invoiceCheck').prop('checked', this.checked);
        });
        
        // Sync Select All when individual checkbox changes
        $(document).on('change', '.invoiceCheck', function () {
            if ($('.invoiceCheck:checked').length === $('.invoiceCheck').length) {
                $('#checkAllInvoices').prop('checked', true);
            } else {
                $('#checkAllInvoices').prop('checked', false);
            }
        });

        // delete invoices 
        
        $(document).on('click', '#deleteSelected', function () {

            let ids = [];
        
            $('.invoiceCheck:checked').each(function () {
                ids.push($(this).val());
            });
        
            if (ids.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No invoice selected',
                    text: 'Please select at least one invoice.'
                });
                return;
            }
        
            Swal.fire({
                title: 'Delete Invoice?',
                text: 'Selected invoice PDFs will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while invoices are being removed.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    $.ajax({
                        url: "{{ route('invoices.deleteInvoice') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            ids: ids
                        },
                        success: function (response) {
        
                            if (response.success) {
        
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'Selected invoices have been deleted.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
        
                                // Remove rows from UI
                                $('.invoiceCheck:checked')
                                    .closest('.list-group-item')
                                    .remove();
        
                                $('#checkAllInvoices').prop('checked', false);
        
                            } else {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: 'Unable to delete invoices.'
                                });
                            }
                        },
                        error: function () {
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    });
                }
            });
        });
        
        
        // Download scrap item list 
        $(document).on("click", ".scrapDownloadAll", function () {

            Swal.fire({
                title: "Download All Scrap Lists?",
                text: "This will download scrap items for all customers",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Download All"
            }).then((result) => {
        
                if (!result.isConfirmed) return;
        
                try {
        
                    let data = [];
        
                    // Header
                    data.push(["SCRAP ITEM LIST - ALL CUSTOMERS"]);
                    data.push(["Generated On", new Date().toLocaleDateString()]);
                    data.push([]);
        
                    // Table Header (final order)
                    data.push([
                        "#",
                        "Customer Name",
                        "Customer Email",
                        "Description",
                        "Item Code",
                        "Price/kilo",
                        "Qty",
                        "Status"
                    ]);
        
                    // Loop through ALL scrap notes
                    let serialNo = 1;
                    $(".scrapNote").each(function () {
        
                        const customerName = $(this).find(".customer-name").text().trim();
                        const customerEmail = $(this).find(".customer-email").text().trim();
        
                        // ONLY scrap items table
                        $(this).find("table").last().find("tbody tr").each(function () {
        
                            let row = [];
        
                            const tds = $(this).find("td");
        
                            row.push(serialNo++);
                            row.push(customerName);         
                            row.push(customerEmail);        
                            row.push(tds.eq(1).text().trim()); 
                            row.push(tds.eq(2).text().trim());
                            row.push(tds.eq(3).text().trim());
                            row.push(tds.eq(4).text().trim());
                            row.push(tds.eq(5).text().trim());
        
                            // NOW push completed row
                            data.push(row);
                        });
                    });
        
                    const ws = XLSX.utils.aoa_to_sheet(data);
        
                    ws["!cols"] = [
                        { wch: 5 },
                        { wch: 25 },
                        { wch: 30 },
                        { wch: 35 },
                        { wch: 15 },
                        { wch: 10 },
                        { wch: 8 },
                        { wch: 12 }
                    ];
        
                    const wb = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(wb, ws, "All Scrap Items");
        
                    XLSX.writeFile(wb, "scrap_list_all.xlsx");
        
                    Swal.fire("Success", "All scrap items downloaded", "success");
        
                } catch (e) {
                    Swal.fire("Error", "Excel generation failed", "error");
                }
            });
        });
        
        
        
        // usersForm some events
        
        $(document).on('change', '#userRole', function () {

            if ($(this).val() === 'customer') {
        
                $(".passwords").hide();
        
                $('input[name="password"]').prop('required', false);
                $('input[name="ConfirmPassword"]').prop('required', false);
        
            } else {
        
                $(".passwords").show();
        
                $('input[name="password"]').prop('required', true);
                $('input[name="ConfirmPassword"]').prop('required', true);
        
            }
        
        });
        // $(document).on('click', '#userRole', function(){
        //   if($(this).val() == 'customer'){
        //       $(".passwords").hide();
        //   }
        //   else{
        //       $(".passwords").show();
        //   }
        // });
        
        
        // Download ABC Note 
        $(document).on("click", ".genrateAbc", async function () {
            
            let clientName = $(this).data("client");
        
            Swal.fire({
                title: "Download ABC?",
                text: "Do you want to download ABC for: " + clientName + "?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, download!",
                cancelButtonText: "Cancel"
            }).then(async (result) => {
        
                if (!result.isConfirmed) return;
        
                Swal.fire({
                    title: "Processing...",
                    text: "Generating ABC PDF, please wait...",
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
        
                try {
                    const jsPDF = window.jspdf.jsPDF;
        
                    const $record = $(this).closest(".customerRecord");
                    const $el = $record.find(".abcNote");
        
                    if (!$el.length) throw new Error("ABC layout not found");
        
                    $el.removeClass("d-none");
        
                    const canvas = await html2canvas($el[0], {
                        scale: 2,
                        useCORS: true
                    });
        
                    const img = canvas.toDataURL("image/png");
        
                    const pdf = new jsPDF("p", "mm", "a4");
                    const pdfWidth = pdf.internal.pageSize.getWidth();
                    const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
        
                    pdf.addImage(img, "PNG", 0, 0, pdfWidth, pdfHeight);
                    pdf.save("ABC.pdf");
        
                    $el.addClass("d-none");
        
                    Swal.fire({
                        icon: "success",
                        title: "Downloaded!",
                        text: "ABC PDF downloaded successfully."
                    });
        
                } catch (error) {
                    console.error(error);
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: error.message
                    });
                }
            });
        });
        
        
        // Uploade Email list pages for Erpag report
        function loadErpagEmails() {
            let url = "{{ route('erpagEmails.index') }}";
        
            $("#loader").show();
        
            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    $('.container-fluid').html(
                        $(response).find('.container-fluid').html()
                    );
                    initListDataTable();
                    $(".dataTables_wrapper").removeClass('d-none');
                },
                complete: function () {
                    $("#loader").hide();
                }
            });
        }
        
        // sales orders email page 
        function loadSalesOrderEmails() {
            let url = "{{ route('erpagEmails.salesOrder_emails') }}";
        
            $("#loader").show();
        
            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    $('.container-fluid').html(
                        $(response).find('.container-fluid').html()
                    );
                    initListDataTable();
                    $(".dataTables_wrapper").removeClass('d-none');
                },
                complete: function () {
                    $("#loader").hide();
                }
            });
        }
        
        
        // Menu click
    
        
        // Upload
        $(document).on('submit', '#emailUploadForm', function (e) {
            e.preventDefault();
        
            let formData = new FormData(this);
        
            $.ajax({
                url: "{{ route('erpagEmails.upload') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $("#loader").show();
                },
                success: function (res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message,
                        footer: `Inserted: ${res.inserted}, Skipped: ${res.skipped}`
                    });
        
                    $('#emailUploadForm')[0].reset();
        
                    // Reload table instantly
                    initListDataTable();
                    loadErpagEmails();
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Something went wrong'
                    });
                },
                complete: function () {
                    $("#loader").hide();
                }
            });
        });
        
        // edit emails table data
        
        $(document).on('click', '.email-edit-btn', function () {

            let row = $(this).closest('tr');
            let email = row.find('.email_addresses').text().trim();
        
            row.find('.email_addresses')
                .html(`<input type="email" class="form-control" value="${email}">`);
        
            $(this)
                .text('Update')
                .removeClass('email-edit-btn btn-success')
                .addClass('email-update-btn btn-primary');
        });

        
        $(document).on('click', '.email-update-btn', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let new_email = row.find('.email_addresses input').val();
            let old_email = row.find('.email_addresses').data('original');
        
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this email address?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('erpagEmails.update') }}",
                        type: "POST",
                        data: {
                            id: id,
                            old_email: old_email,
                            new_email: new_email,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
        
                            // Replace input back to text
                            row.find('.email_addresses')
                                .text(new_email)
                                .data('original', new_email);
        
                            // Switch button back to Edit
                            row.find('.email-update-btn')
                                .text('Edit')
                                .removeClass('email-update-btn btn-primary')
                                .addClass('email-edit-btn btn-success');
        
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message || 'Email updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
        
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
        
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!'
                                });
                            }
                        }
                    });
                }
            });
        });
        
        
        
        
        // ERPAG Update emails addresses for sales orders 
        
        $(document).on('click', '.salesorderEmail-edit-btn', function () {

            let row = $(this).closest('tr');
            let email = row.find('.email_addresses').text().trim();
        
            row.find('.email_addresses')
                .html(`<input type="email" class="form-control" value="${email}">`);
        
            $(this)
                .text('Update')
                .removeClass('salesorderEmail-edit-btn btn-success')
                .addClass('salesorderEmail-update-btn btn-primary');
        });

        
        $(document).on('click', '.salesorderEmail-update-btn', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let new_email = row.find('.email_addresses input').val();
            let old_email = row.find('.email_addresses').data('original');
        
            // Confirm update
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this email address?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('erpagEmails.salesorder_updateEmail') }}",
                        type: "POST",
                        data: {
                            id: id,
                            old_email: old_email,
                            new_email: new_email,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
        
                            // Replace input back to text
                            row.find('.email_addresses')
                                .text(new_email)
                                .data('original', new_email);
        
                            // Switch button back to Edit
                            row.find('.salesorderEmail-update-btn')
                                .text('Edit')
                                .removeClass('salesorderEmail-update-btn btn-primary')
                                .addClass('salesorderEmail-edit-btn btn-success');
        
                            // Success popup
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message || 'Email updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
        
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (key, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
        
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!'
                                });
                            }
                        }
                    });
                }
            });
        });
        
        
        
        
        // delete email's table row
        
        $(document).on('click', '.email-delete-btn', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
            let email = row.find('.email_addresses').data('original');
        
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to delete this email address?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('erpagEmails.delete') }}",
                        type: "POST",
                        data: {
                            id: id,
                            email: email,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function () {
        
                            //Instantly hide deleted row
                            row.remove();
        
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Email address deleted successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Try again!'
                            });
                        }
                    });
                }
            });
        });
        
        
        
        // Delete for Erpag sales orders' email addresses
        $(document).on('click', '.salesorderEmail-delete-btn', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
            let email = row.find('.email_addresses').data('original');
        
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to delete this email address?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('erpagEmails.salesorder_deleteEmail') }}",
                        type: "POST",
                        data: {
                            id: id,
                            email: email,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function () {
        
                            //Instantly hide deleted row
                            row.remove();
        
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Email address deleted successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Try again!'
                            });
                        }
                    });
                }
            });
        });
        
        
        $(document).on('click', '.add-email', function () {

            let newField = `
                <div class="input-group mb-2 email-row">
                    <input type="email"
                           name="emails[]"
                           class="form-control"
                           placeholder="Enter email address"
                           required>
        
                    <button type="button"
                            class="btn btn-danger remove-email">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            `;
        
            $('#emailFields').append(newField);
        });
        
        // Remove field
        $(document).on('click', '.remove-email', function () {
            $(this).closest('.email-row').remove();
        });
        
        
        
        $(document).off("submit", "#addEmailsForm").on("submit", "#addEmailsForm", function (event) {
            event.preventDefault();
            event.stopImmediatePropagation(); 
        
            let $form = $(this);
        
            $.ajax({
                type: "POST",
                url: "{{ route('erpagEmails.addEmails') }}",
                data: $form.serialize(),
                dataType: "json",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
        
                success: function (response) {
        
                    if (response.status) {
        
                        let message = response.message || "Email processing completed.";
        
                        if (response.duplicate_count > 0) {
                            message += `\n\nDuplicates skipped:\n${response.duplicate_emails.join(', ')}`;
                        }
        
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: message,
                            confirmButtonText: "OK"
                        });
        
                        $form[0].reset();
        
                        const modalEl = document.getElementById("exampleModal");
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
        
                        loadErpagEmails(); // AJAX refresh only
                    }
                },
        
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let message = "";
        
                        $.each(xhr.responseJSON.errors, function (_, value) {
                            message += value[0] + "\n";
                        });
        
                        Swal.fire({
                            icon: "warning",
                            title: "Validation Error",
                            text: message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Something went wrong. Please try again later."
                        });
                    }
                }
            });
        });
        
        
        
        // add email for sales orders 
        
        $(document).off("submit", "#salesOrder_addEmails").on("submit", "#salesOrder_addEmails", function (event) {
            event.preventDefault();
            event.stopImmediatePropagation(); 
        
            let $form = $(this);
        
            $.ajax({
                type: "POST",
                url: "{{ route('erpagEmails.salesOrder_addEmail') }}",
                data: $form.serialize(),
                dataType: "json",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
        
                success: function (response) {
        
                    if (response.status) {
        
                        let message = response.message || "Email processing completed.";
        
                        if (response.duplicate_count > 0) {
                            message += `\n\nDuplicates skipped:\n${response.duplicate_emails.join(', ')}`;
                        }
        
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: message,
                            confirmButtonText: "OK"
                        });
        
                        $form[0].reset();
        
                        const modalEl = document.getElementById("exampleModal");
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
        
                        loadSalesOrderEmails(); // AJAX refresh only
                    }
                },
        
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let message = "";
        
                        $.each(xhr.responseJSON.errors, function (_, value) {
                            message += value[0] + "\n";
                        });
        
                        Swal.fire({
                            icon: "warning",
                            title: "Validation Error",
                            text: message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Something went wrong. Please try again later."
                        });
                    }
                }
            });
        });
        
        
        function getSheduleData(){
            let url = "{{route('setTime')}}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {   
                    // $('.container-fluid')[0].outerHTML = 
                    //     $(response).find('.container-fluid')[0].outerHTML;
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        }
        
        $(document).on('click', '#scriptRunTime', function(e){
            e.preventDefault();
            $("#loader").show();
            getSheduleData();
        });
        
        
        // Form 1 - Sales Report Schedule
        $(document).on('submit', '#setSchedule', function(e) {
            e.preventDefault();
        
            let $form = $(this);
        
            $.ajax({
                type: 'POST',
                url: "{{ route('insertShedule') }}",
                data: $form.serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message
                        });
                        $form[0].reset();
                        getSheduleData();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let message = "";
                        $.each(xhr.responseJSON.errors, function (_, value) {
                            message += value[0] + "\n";
                        });
                        Swal.fire({
                            icon: "warning",
                            title: "Validation Error",
                            text: message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Something went wrong. Please try again later."
                        });
                    }
                }
            });
        });
        
        // Form 2 - Sales Order Schedule
        $(document).on('submit', '#setSchedule2', function(e) {
            e.preventDefault();
        
            let $form = $(this);
        
            $.ajax({
                type: 'POST',
                url: "{{ route('insertShedule') }}",
                data: $form.serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message
                        });
                        $form[0].reset();
                        getSheduleData();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let message = "";
                        $.each(xhr.responseJSON.errors, function (_, value) {
                            message += value[0] + "\n";
                        });
                        Swal.fire({
                            icon: "warning",
                            title: "Validation Error",
                            text: message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Something went wrong. Please try again later."
                        });
                    }
                }
            });
        });
        
        $('.sidebar-link').on('click', function() {
            // Check if screen width is less than 768px (mobile)
            if ($(window).width() < 768) {
                $('.nav-toggler').trigger('click');
            }
        });
        
        
        // Erpag summary page 
        $(document).on('click', '#erpagItemSummary', function(e){
            e.preventDefault();
            $("#loader").show();
            let url = "{{route('summaryErpagSalesReports')}}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {   
                    $('.container-fluid').html($(response).find('.container-fluid').html());
                    window.history.pushState({path: url}, '', url);
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
    
        // Sales Report's Emails submenu click
        $(document).on('click', '#erpagSalesReportEmails > a', function (e) {
            e.preventDefault();
        
            // Reset sidebar active states
            $('.sidebar-nav li').removeClass('selected');
            $('.sidebar-nav a').removeClass('active');
        
            // Activate this item and its parent
            $('#erpagSalesReportEmails').addClass('selected');
            $('#erpagSalesReportEmails > a').addClass('active');
            $('#erpagEmailsPage').addClass('selected');
            $('#erpagEmailsPage').children('ul.first-level').show();
        
            // Load the content (your existing function)
            loadErpagEmails();
            window.history.pushState({}, '', "{{ route('erpagEmails.index') }}");
            initListDataTable();
        }); 
    
        // Sales Order's Emails submenu click
        $(document).on('click', '#erpagSalesOrderEmails > a', function (e) {
            e.preventDefault();
        
            // Reset sidebar active states
            $('.sidebar-nav li').removeClass('selected');
            $('.sidebar-nav a').removeClass('active');
        
            // Activate this item and its parent
            $('#erpagSalesOrderEmails').addClass('selected');
            $('#erpagSalesOrderEmails > a').addClass('active');
            $('#erpagEmailsPage').addClass('selected');
            $('#erpagEmailsPage').children('ul.first-level').show();
        
            loadSalesOrderEmails();
            window.history.pushState({}, '', "{{ route('erpagEmails.salesOrder_emails') }}");
            initListDataTable();
            
        });
        
        
        
        // emails uploade for sales orders 
        
        // Upload
        $(document).on('submit', '#emailUploadFor_salesOrder', function (e) {
            e.preventDefault();
        
            let formData = new FormData(this);
        
            $.ajax({
                url: "{{ route('erpagEmails.uploadEmails') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $("#loader").show();
                },
                success: function (res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message,
                        footer: `Inserted: ${res.inserted}, Skipped: ${res.skipped}`
                    });
        
                    $('#emailUploadFor_salesOrder')[0].reset();
        
                    // Reload table instantly
                    initListDataTable();
                    loadSalesOrderEmails();
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Something went wrong'
                    });
                },
                complete: function () {
                    $("#loader").hide();
                }
            });
        });
        
        
        $(document).on('click', '#saveTargetBtn', function () {

            let target = $('#invoicedTarget').val();
        
            $.ajax({
                type: 'POST',
                url: "{{ route('invoicedTarget') }}",
                data: {
                    target_value: target,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
        
                    if (response.status) {
                        Swal.fire("Success", response.message, "success");
        
                        $('#invoicedTarget').prop('readonly', true);
                        $('#saveTargetBtn').hide();
                        $('#editTargetBtn').show();
                    }
                    loadLocations();
                },
        
                error: function (xhr) {
    
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let message = '';
        
                        $.each(errors, function (key, value) {
                            message += value[0] + "\n";
                        });
        
                        Swal.fire("Validation Error", message, "warning");
                    } else {
                        Swal.fire("Error", "Something went wrong", "error");
                    }
                }
            });
        });
        
        // EDIT ICON CLICK
        $(document).on('click', '#editTargetBtn', function () {
        
            $('#invoicedTarget').prop('readonly', false).focus();
        
            $('#saveTargetBtn').show();
            $('#editTargetBtn').hide();
        });
        
        
        // load xeroLocationTarget page
        
        $(document).on('click', '#xeroLocationTargets', function(e) {
            e.preventDefault();
            $("#loader").show();
            
            let url = "{{ route('xeroLocationTargets.xeroLocationTarget') }}";
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {   
                    $('.container-fluid')[0].outerHTML = $(response).find('.container-fluid')[0].outerHTML;
                    window.history.pushState({path: url}, '', url);
                    initListDataTable();
                    
                    $(".dataTables_wrapper").addClass('d-none');
                    
                    applyCustomerFilters();
                    loadLocations();
                    
                    
                },
                error: function() {
                    alert('Error loading page!');
                },
                complete: function() {
                    $("#loader").hide();
                }
            });
        });
        
        
        $(document).on('click', '.add-ac-btn', function () {

            let newField = `
                <div class="input-group mb-2 ac-row">
                    <input type="text"
                           name="account_codes[]"
                           class="form-control"
                           placeholder="e.g. 2004 — Specials">
        
                    <button type="button"
                            class="btn btn-danger remove-ac-btn">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            `;
        
            $('#accountCodeFields').append(newField);
        });
        
        
        // Remove field
        $(document).on('click', '.remove-ac-btn', function () {
            $(this).closest('.ac-row').remove();
        });
        
    
        
        
        $('#xerolocationTargetForm').on('submit', function (event) {
            event.preventDefault();
        
            let form = $(this);
        
            $.ajax({
                type: 'POST',
                url: "{{ route('xeroLocationTargets.create') }}",
                data: form.serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
        
                success: function (response) {
        
                    if (response.status) {
        
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
        
                            form[0].reset();
        
                            $('#accountCodeFields').html(`
                                <div class="input-group mb-2 ac-row">
                                    <input type="text" name="account_codes[]" class="form-control">
                                    <button type="button" class="btn btn-success add-ac-btn">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            `);
        
                            $('#addLocationModal').modal('hide');
                        });
                        
                        loadLocations();
        
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Something went wrong'
                        });
                    }
                },
        
                error: function (xhr) {
        
                    if (xhr.status === 422) {
        
                        let errors = xhr.responseJSON.errors;
                        let msg = '';
        
                        $.each(errors, function (key, value) {
                            msg += value + '\n';
                        });
        
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validation Error',
                            text: msg
                        });
        
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Unexpected error occurred.'
                        });
                    }
                }
            });
        });
        
        
        
        
        $(document).on('click', '.targetLocation-edit', function () {

            let row = $(this).closest('tr');
        
            $(this).text('Update').removeClass('targetLocation-edit btn-success')
                .addClass('targetLocation-update btn-primary');
        
            let location = row.find('.location').text();
            let target = row.find('.target').text().replace('£', '').trim();
            let account = row.find('.account_code').text();
        
            row.find('.location').html(`<input type="text" class="form-control" value="${location}">`);
            row.find('.target').html(`<input type="number" class="form-control" value="${target}">`);
            row.find('.account_code').html(`<input type="text" class="form-control" value="${account}">`);
        });
        
        $(document).on('click', '.targetLocation-update', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let location = row.find('.location input').val();
            let target = row.find('.target input').val();
            let account_code = row.find('.account_code input').val();
        
            Swal.fire({
                title: "Are you sure?",
                text: "Update this record?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('xeroLocationTargets.update') }}",
                        type: "POST",
                        data: {
                            id: id,
                            location: location,
                            target: target,
                            account_code: account_code,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function () {
        
                            row.find('.location').text(location);
                            row.find('.target').text(target);
                            row.find('.account_code').text(account_code);
        
                            row.find('.targetLocation-update')
                                .text('Edit')
                                .removeClass('targetLocation-update btn-primary')
                                .addClass('targetLocation-edit btn-success');
        
                            Swal.fire("Updated!", "", "success");
                        }
                    });
                }
            });
        });
        
        $(document).on('click', '.targetLocation-delete', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
        
            Swal.fire({
                title: "Are you sure?",
                text: "This record will be deleted permanently!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('xeroLocationTargets.delete') }}",
                        type: "POST",
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
        
                            row.remove();
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Record has been deleted.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function () {
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong!'
                            });
                        }
                    });
                }
            });
        });
        
        
        // load Email list pages for Erpag report
        function loadLocationTargetEmails() {
            let url = "{{ route('xeroLocationTargets.emails') }}";
        
            $("#loader").show();
        
            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    $('.container-fluid').html(
                        $(response).find('.container-fluid').html()
                    );
                    initListDataTable();
                    $(".dataTables_wrapper").removeClass('d-none');
                },
                complete: function () {
                    $("#loader").hide();
                }
            });
        }
        
        // Load Location Target Emails Page
        
        $(document).on('click', '#locationTargetEmails > a', function (e) {
            e.preventDefault();
        
            // Reset sidebar active states
            $('.sidebar-nav li').removeClass('selected');
            $('.sidebar-nav a').removeClass('active');
        
            // Activate current item
            $('#locationTargetEmails').addClass('selected');
            $('#locationTargetEmails > a').addClass('active');
        
            // Open parent menu
            $('#locationTargets').addClass('selected');
            $('#locationTargets').children('ul.first-level').show();
        
            // Load page
            loadLocationTargetEmails();
        
            // Update URL
            window.history.pushState({}, '', "{{ route('xeroLocationTargets.emails') }}");
        });
        
        $(document).on('click', '.locationTarget-add-email', function () {

            let newField = `
                <div class="input-group mb-2 locationTarget-email-row flex-nowrap">
        
                    <input type="email"
                           name="emails[]"
                           class="form-control"
                           placeholder="Enter email address"
                           required>
        
                    <button type="button"
                            class="btn btn-danger locationTarget-remove-email">
        
                        <i class="fas fa-minus"></i>
        
                    </button>
        
                </div>
            `;
            $('#locationTargetEmailFields').append(newField);
        });
        
        
        // Remove email field
        $(document).on('click', '.locationTarget-remove-email', function () {
            $(this).closest('.locationTarget-email-row').remove();
        });
        
        
        // add email addresses for location targets report
        
        $(document).off("submit", "#locationTarget_addEmailsForm").on("submit", "#locationTarget_addEmailsForm", function (event) {
            
            event.preventDefault();
            event.stopImmediatePropagation();
        
            let $form = $(this);
        
            $.ajax({
        
                type: "POST",
        
                url: "{{ route('xeroLocationTargets.addEmails') }}",
        
                data: $form.serialize(),
        
                dataType: "json",
        
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
        
                success: function (response) {
        
                    if (response.status) {
        
                        let message = response.message || "Emails added successfully.";
        
                        // duplicate emails message
                        if (response.duplicate_count > 0) {
        
                            message += `\n\nDuplicates skipped:\n${response.duplicate_emails.join(', ')}`;
                        }
        
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: message,
                            confirmButtonText: "OK"
                        });
        
                        // reset form
                        $form[0].reset();
        
                        // keep only first field
                        $('#locationTargetEmailFields').html(`
                            <div class="input-group mb-2 locationTarget-email-row flex-nowrap">
        
                                <input type="email"
                                       name="emails[]"
                                       class="form-control"
                                       placeholder="Enter email address"
                                       required>
        
                                <button type="button"
                                        class="btn btn-success locationTarget-add-email">
        
                                    <i class="fas fa-plus"></i>
        
                                </button>
        
                            </div>
                        `);
        
                        // close modal
                        const modalEl = document.getElementById("locationTargetEmailModal");
        
                        const modal = bootstrap.Modal.getInstance(modalEl);
        
                        if (modal) {
                            modal.hide();
                        }
        
                        // reload table/content
                        loadLocationTargetEmails();
                    }
                },
        
                error: function (xhr) {
        
                    // validation errors
                    if (xhr.status === 422) {
        
                        let message = "";
        
                        $.each(xhr.responseJSON.errors, function (_, value) {
        
                            message += value[0] + "\n";
                        });
        
                        Swal.fire({
                            icon: "warning",
                            title: "Validation Error",
                            text: message
                        });
        
                    } else {
        
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Something went wrong. Please try again later."
                        });
                    }
                }
            });
        });
        
        // uploade email addresses sheet of Loaction Targets
        
        $(document).off('submit', '#locationTarget_emailUploadForm').on('submit', '#locationTarget_emailUploadForm', function (e) {

            e.preventDefault();
            e.stopImmediatePropagation();
    
            let form = this;
            let formData = new FormData(form);
    
            $.ajax({
                url: "{{ route('xeroLocationTargets.upload') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
    
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
    
                beforeSend: function () {
                    $("#loader").show();
                },
    
                success: function (res) {
    
                    if (res.status || res.success) {
    
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: res.message || 'File uploaded successfully',
                            footer: `Inserted: ${res.inserted ?? 0}, Skipped: ${res.skipped ?? 0}`
                        });
    
                        // reset form
                        form.reset();
    
                        // reload data
                        if (typeof initListDataTable === "function") {
                            initListDataTable();
                        }
    
                        if (typeof loadErpagEmails === "function") {
                            loadErpagEmails();
                        }
                    }
                },
    
                error: function (xhr) {
    
                    let message = "Something went wrong";
    
                    if (xhr.status === 422) {
    
                        let errors = xhr.responseJSON?.errors;
    
                        if (errors) {
                            message = Object.values(errors).map(e => e[0]).join("\n");
                        }
    
                    } else {
                        message = xhr.responseJSON?.message || message;
                    }
    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: message
                    });
                },
    
                complete: function () {
                    $("#loader").hide();
                }
            });
        });
        
        
        // Editable location target record table 
        
        $(document).on('click', '.locationTargetEmail-edit-btn', function () {

            let row = $(this).closest('tr');
        
            let emailCell = row.find('.locationTarget_email_address');
            let email = emailCell.text().trim();
        
            // store original if not already stored
            emailCell.data('original', email);
        
            // replace text with input
            emailCell.html(`
                <input type="email"
                       class="form-control locationTarget-email-input"
                       value="${email}">
            `);
        
            // change button to update
            $(this)
                .text('Update')
                .removeClass('locationTargetEmail-edit-btn btn-success')
                .addClass('locationTargetEmail-update-btn btn-primary');
        });
        
        
        // update location target email adresses -
        $(document).on('click', '.locationTargetEmail-update-btn', function () {

            let row = $(this).closest('tr');
            let id = row.data('id');
        
            let emailCell = row.find('.locationTarget_email_address');
        
            let new_email = emailCell.find('input').val();
            let old_email = emailCell.data('original');
        
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update this email address?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Yes, update it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('xeroLocationTargets.updateEmailAddress') }}",
                        type: "POST",
                        data: {
                            id: id,
                            old_email: old_email,
                            new_email: new_email,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
        
                            // revert back to text
                            emailCell
                                .text(new_email)
                                .data('original', new_email);
        
                            // switch button back to Edit
                            row.find('.locationTargetEmail-update-btn')
                                .text('Edit')
                                .removeClass('locationTargetEmail-update-btn btn-primary')
                                .addClass('locationTargetEmail-edit-btn btn-success');
        
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message || 'Email updated successfully.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
        
                        error: function (xhr) {
        
                            if (xhr.status === 422) {
        
                                let errors = xhr.responseJSON.errors;
                                let message = "";
        
                                $.each(errors, function (_, value) {
                                    message += value[0] + "<br>";
                                });
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: message
                                });
        
                            } else {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Something went wrong. Try again!'
                                });
                            }
                        }
                    });
                }
            });
        });
        
        
        // delete email addresses from the location target email addresses table 
        
        $(document).on('click', '.locationTargetEmail-delete-btn', function () {

            let row = $(this).closest('tr');
        
            let id = row.data('id');
        
            let email = row.find('.locationTarget_email_address')
                           .data('original');
        
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to delete this email?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel"
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    $.ajax({
                        url: "{{ route('xeroLocationTargets.deleteEmailAddress') }}",
                        type: "POST",
        
                        data: {
                            id: id,
                            email: email,
                            _token: "{{ csrf_token() }}"
                        },
        
                        success: function (response) {
        
                            if (response.success) {
        
                                // remove row from table
                                row.remove();
        
                                Swal.fire({
                                    icon: "success",
                                    title: "Deleted!",
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });
        
                            } else {
        
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: response.error
                                });
                            }
                        },
        
                        error: function () {
        
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "Something went wrong."
                            });
                        }
                    });
                }
            });
        });
        
        
        
        // Set(insert) xero location target time shedule
        
        // Form 2 - Sales Order Schedule
        $(document).on('submit', '#setSchedule_LocationTarget', function(e) {
            e.preventDefault();
        
            let $form = $(this);
        
            $.ajax({
                type: 'POST',
                url: "{{ route('xeroLocationTargets.insert_XLT_Shedule') }}",
                data: $form.serialize(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message
                        });
                        $form[0].reset();
                        getSheduleData();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let message = "";
                        $.each(xhr.responseJSON.errors, function (_, value) {
                            message += value[0] + "\n";
                        });
                        Swal.fire({
                            icon: "warning",
                            title: "Validation Error",
                            text: message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Server Error",
                            text: "Something went wrong. Please try again later."
                        });
                    }
                }
            });
        });
        
        
        // Sales Reports Email Addresses Checked
        $(document).on('change', '#salesReportCheckbox', function () {

            let isChecked = $(this).is(':checked');
        
            $('.row-checkbox').prop('checked', isChecked);
        });
        
        
        // Delete Selected Erpag Sales Report's Emails
        $(document).on('click', '#erpagSalesReportEmails_deleteChecked', function () {
        
            let ids = [];
            $('.row-checkbox:checked').each(function () {
                ids.push($(this).val());
            });
        
            if (ids.length === 0) {
        
                Swal.fire({
                    icon: 'warning',
                    title: 'No record selected',
                    text: 'Please select at least one email address.'
                });
        
                return;
            }
        
            Swal.fire({
                title: 'Delete Emails?',
                text: 'Selected email addresses will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    $.ajax({
                        url: "{{route('erpagEmails.salesReport_CheckedEmails')}}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            ids: ids
                        },
        
                        success: function (response) {
        
                            if (response.success) {
        
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
        
                                $('.row-checkbox:checked')
                                    .closest('tr')
                                    .remove();
        
                                $('#salesReportCheckbox').prop('checked', false);
        
                            } else {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: 'Unable to delete records.'
                                });
                            }
                        },
        
                        error: function () {
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong.'
                            });
                        }
                    });
        
                }
        
            });
        
        });
        
        //end
        
        // Sales Reports Email Addresses Checked
        
        $(document).on('change', '#salesOrdersCheckbox', function () {

            let isChecked = $(this).is(':checked');
        
            $('.row-checkbox').prop('checked', isChecked);
        });
        
        $(document).on('click', '#erpagSalesOrdersEmails_deleteChecked', function () {
        
            let ids = [];
            $('.row-checkbox:checked').each(function () {
                ids.push($(this).val());
            });
        
            if (ids.length === 0) {
        
                Swal.fire({
                    icon: 'warning',
                    title: 'No record selected',
                    text: 'Please select at least one email address.'
                });
        
                return;
            }
        
            Swal.fire({
                title: 'Delete Emails?',
                text: 'Selected email addresses will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    $.ajax({
                        url: "{{route('erpagEmails.salesOrders_CheckedEmails')}}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            ids: ids
                        },
        
                        success: function (response) {
        
                            if (response.success) {
        
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
        
                                $('.row-checkbox:checked')
                                    .closest('tr')
                                    .remove();
        
                                $('#salesReportCheckbox').prop('checked', false);
        
                            } else {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: 'Unable to delete records.'
                                });
                            }
                        },
        
                        error: function () {
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong.'
                            });
                        }
                    });
        
                }
        
            });
        
        });
        
        
        // Location Target Reports Email Addresses Checked
        
        $(document).on('change', '#locationTargetCheckbox', function () {

            let isChecked = $(this).is(':checked');
        
            $('.row-checkbox').prop('checked', isChecked);
        });
        
         $(document).on('click', '#erpagLocationTargetEmails_deleteChecked', function () {
        
            let ids = [];
            $('.row-checkbox:checked').each(function () {
                ids.push($(this).val());
            });
        
            if (ids.length === 0) {
        
                Swal.fire({
                    icon: 'warning',
                    title: 'No record selected',
                    text: 'Please select at least one email address.'
                });
        
                return;
            }
        
            Swal.fire({
                title: 'Delete Emails?',
                text: 'Selected email addresses will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
        
                if (result.isConfirmed) {
        
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
        
                    $.ajax({
                        url: "{{route('xeroLocationTargets.locationTarget_CheckedEmails')}}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            ids: ids
                        },
        
                        success: function (response) {
        
                            if (response.success) {
        
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
        
                                $('.row-checkbox:checked')
                                    .closest('tr')
                                    .remove();
        
                                $('#salesReportCheckbox').prop('checked', false);
        
                            } else {
        
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed',
                                    text: 'Unable to delete records.'
                                });
                            }
                        },
        
                        error: function () {
        
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong.'
                            });
                        }
                    });
        
                }
        
            });
        
        });

        
    });
    
    
    
    // scrap list groping and toggle 
    
    function toggleCustomerItems(customerSlug) {
        const $itemsDiv = $('.customer-items-' + customerSlug);
        const $icon = $('#icon-' + customerSlug);
    
        if ($itemsDiv.length === 0) {
            return;
        }
        $itemsDiv.toggle();
        $icon.text($itemsDiv.is(':visible') ? '▼' : '▶');
    }
    
    
    window.addEventListener('popstate', function (e) {
        let url = window.location.href;
    
        $("#loader").show();
    
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                let newContent = $(response).find('.container-fluid');
    
                if (newContent.length) {
                    $('.container-fluid')[0].outerHTML = newContent[0].outerHTML;
                } else {
                    $('.container-fluid').html(response);
                }
                SidebarMenuActive();
                initListDataTable();
                applyCustomerFilters();
                loadLocations();
    
                $(".customerRecord .dataTables_wrapper").addClass('d-none');
    
            },
            error: function () {
                window.location.reload();
            },
            complete: function () {
                $("#loader").hide();
            }
        });
    });

</script>
Designed and Developed by <a href="https://utsrepairs.co.uk/repairService/">UTS Repair Service</a>.
