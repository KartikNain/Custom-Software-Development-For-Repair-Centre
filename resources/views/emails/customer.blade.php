<?php
$Aprovel = '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="jCDwgz1OfcoFzZoVGNhtu8rN8hfLUktEBAHsrLUy">
    <title>Repair Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light py-5">

    <div class="container bg-white p-4 rounded-4 shadow-sm">
        <div class="text-center mb-4">
            <h2 class="text-primary fw-bold">Repair Details Summary</h2>
            <p class="text-muted">Please review your repairable items and total cost below.</p>
        </div>

        <?php

        $totalPrice = 0;
        $repairableCount = 0;
        foreach ($data as $item) {
            if (($item['tag_status'] ?? '') === 'Repair') {
                $totalPrice += (float) ($item['price'] ?? 0);
                $repairableCount++;
            }
        }
        
        ?>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Description &nbsp &nbsp <button class="btn btn-primary select-all" type="button"> select all </button></th>
                        <th>Code</th>
                        <th>Price</th>
                        <th>Tag Status</th>
                        <th>Descount Price</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php //dd($data); ?>
                    @foreach($data as $item)
                    
                    <tr>
                        <td class="desc_id"><?php if (!empty($item['tag_status'])) { ?><input type="checkbox" class="aproveItems"><?php } ?>&nbsp {{ $item['description'] ?? '-' }}</td>
                        <td class="code">{{ $item['code'] ?? '-' }}</td>
                        <td class="price">{{ $item['price'] ?? '-' }}</td>
                        <td class="tag_status">
                            @if(($item['tag_status'] ?? '') === 'Repair')
                            <span class="badge bg-warning text-dark">Repair</span>
                            @elseif(($item['tag_status'] ?? '') === 'Scrap')
                            <span class="badge bg-secondary">Scrap</span>
                            @else
                            {{$item['tag_status'] ?? '-' }}
                            @endif
                        </td>
                        <td class="price">{{ $item['descount_price'] ?? '-' }}</td>
                        <td class="quantity">{{ $item['quantity'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <p id="selectCheckbox" style="display:none;"></p>
            <div class="mb-3">
                <label for="Note" class="form-label fw-semibold">Add Note (Optional)</label>
                <textarea
                    class="form-control"
                    id="note"
                    rows="3"
                    placeholder="Write your note here..."></textarea>
            </div>

        </div>

        <!-- Approval Section -->
        <div class="mt-4 p-3 border rounded bg-light">
            <h5 class="fw-semibold text-primary mb-2">Approval Required</h5>
            <p class="mb-2 text-muted">Please confirm if you want to proceed with the above repairable items and total cost.</p>
            <p class="small text-secondary mb-3"><em>Click "Approve" to confirm or "Reject" if not approved.</em></p>

            <div class="d-flex justify-content-center align-items-center gap-4">
                <div class="form-check form-check-inline">
                    <input class="form-check-input action" type="radio" name="approvalStatus" data-id="<?php echo $CustomerEmail; ?>" id="approve" value="Approve" <?php if ($Aprovel == 'Approve') {
                                                                                                                                                                        echo 'checked';
                                                                                                                                                                    } ?>>
                    <label class="form-check-label text-success fw-bold" for="approve">Approve</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input action" type="radio" name="approvalStatus" id="reject" data-id="<?php echo $CustomerEmail; ?>" value="Reject" <?php if ($Aprovel == 'Reject') {
                                                                                                                                                                        echo 'checked';
                                                                                                                                                                    } ?>>
                    <label class="form-check-label text-danger fw-bold" for="reject">Reject</label>
                </div>
            </div>
            <button type="button" id="submitBtn" class="btn btn-primary mt-3 px-5">Submit</button>

        </div>

        <div class="text-center mt-4 text-muted small">
            <p>Thank you for your time and review!</p>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {

            let selectedRows = new Set([]);
            let isAlreadySubmitted = false; // 🔥 NEW FLAG

            // ==========================
            // CHECK IF ALREADY APPROVED
            // ==========================
            $(function() {
                let rowId = $('td.desc_id').first().attr('data-number');

                $.ajax({
                    type: "GET",
                    url: "{{ route('getRowId') }}",
                    data: {
                        rowId: rowId
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(data) {

                        if (data.items && data.items.length > 0) {
                            const status = data.items[0].aprovel_status;

                            if (status === "Approve" || status === "Reject") {
                                isAlreadySubmitted = true; // 🔥 Important
                                $("#submitBtn").hide();
                                $(".aproveItems").hide();
                                $("#selectCheckbox").hide();
                            }
                        }
                    }
                });
            });

            // ==========================
            // Extract row number
            // ==========================
            $(".desc_id").each(function() {
                let fullText = $(this).clone().children().remove().end().text().trim();
                let num = fullText.match(/^\d+/);

                if (num) {
                    $(this).attr("data-number", num[0]);
                    let cleanedText = fullText.replace(/^\d+\s*/, '');

                    $(this).contents().filter(function() {
                        return this.nodeType === 3;
                    }).first().replaceWith(' ' + cleanedText);
                }
            });

            // ==========================
            // Checkbox selection listener
            // ==========================
            $(".aproveItems").change(function() {
                $(".aproveItems:checked").each(function() {
                    let num = $(this).closest(".desc_id").data("number");
                    if (num) selectedRows.add(num);
                });
            });
            
            $(".select-all").on("click", function () {
                $(".aproveItems").prop("checked", true);
                // collect ids
                $(".aproveItems:checked").each(function () {
                    let num = $(this).closest(".desc_id").data("number");
                    if (num) selectedRows.add(num);
                });
            });

            // ==========================
            // INIT
            // ==========================
            toggleCheckboxes();

            $(".action").change(function() {
                toggleCheckboxes();
            });

            $(document).on("change", ".aproveItems", function() {
                handleCheckboxSelection();
            });



            // select all items on click
            function select_all(){
                $(".aproveItems").prop("checked", true);
                handleCheckboxSelection();
            }
            
            $(".select-all").click(function(){
                    select_all();
            });

            // ==========================
            // TOGGLE CHECKBOXES (UPDATED)
            // ==========================
            function toggleCheckboxes() {

                if (isAlreadySubmitted) {
                    $("#submitBtn").hide();
                    $(".aproveItems").hide();
                    $("#selectCheckbox").hide();
                    return; // 🔥 Prevent further code
                }

                let selectedVal = $(".action:checked").val();

                if (selectedVal === "Approve") {
                    $(".aproveItems").show();
                    $(".select-all").show();
                    handleCheckboxSelection();
                } else {
                    $(".aproveItems").hide().prop("checked", false);
                     $(".select-all").hide();
                    $("#selectCheckbox").hide();
                    $("#submitBtn").show();
                }
            }

            // ==========================
            // HANDLE SELECTION (UPDATED)
            // ==========================
            function handleCheckboxSelection() {

                if (isAlreadySubmitted) {
                    $("#submitBtn").hide();
                    return;
                }

                let checkedCount = $(".aproveItems:visible:checked").length;

                if (checkedCount === 0) {
                    $("#submitBtn").hide();
                    $("#selectCheckbox").show().html("Please select the approval item").css({
                        "color": "red",
                        "font-weight": "bold",
                        "margin-top": "10px"
                    });
                } else {
                    $("#selectCheckbox").hide();
                    $("#submitBtn").show();
                }
            }

            // ==========================
            // SUBMIT BUTTON CLICK
            // ==========================
            $("#submitBtn").click(function() {

                let note = $("#note").val();
                let customerResponse = $(".action:checked").val();
                let customerEmail = $(".action:checked").attr('data-id');

                if (!customerResponse) {
                    Swal.fire("Please select Approve or Reject before submitting.");
                    return;
                }

                let selectedItems = [];

                // HANDLE APPROVE
                if (customerResponse === "Approve") {

                    let checkedCount = $(".aproveItems:visible:checked").length;

                    if (checkedCount === 0) {
                        $("#selectCheckbox").show().html("Please select the approval item").css("color", "red");
                        return;
                    }

                    $(".aproveItems:visible:checked").each(function() {
                        let row = $(this).closest("tr");
                        let description = row.find(".desc_id").clone().children().remove().end().text().trim();
                        let code = row.find("td:nth-child(2)").text().trim();
                        let tag_status = row.find(".tag_status span").text().trim();
                        let quantity = row.find("td:nth-child(4)").text().trim();
                        console.log(description, code);
                        selectedItems.push({
                            description: description,
                            code: code,
                            tag_status: tag_status
                        });
                    });
                }

                // HANDLE REJECT (all rows)
                if (customerResponse === "Reject") {

                    $("table tr").each(function() {

                        let descCell = $(this).find(".desc_id");
                        if (descCell.length) {

                            let row = $(this);
                            let description = descCell.clone().children().remove().end().text().trim();
                            let code = row.find("td:nth-child(2)").text().trim();
                            let tag_status = row.find(".tag_status span").text().trim();
                            let dataNumber = descCell.data("number");

                            if (description && code) {
                                selectedItems.push({
                                    description: description,
                                    code: code,
                                    tag_status: tag_status,
                                });

                                if (dataNumber) {
                                    selectedRows.add(dataNumber);
                                }
                            }
                        }
                    });
                }

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, submit it!"
                }).then((result) => {
                    if (result.isConfirmed) {

                        Swal.fire({
                            title: "Submitting...",
                            text: "Please wait...",
                            icon: "info",
                            showConfirmButton: false,
                            allowOutsideClick: false
                        });

                        $("#submitBtn").hide();

                        $.ajax({
                            type: "POST",
                            url: "{{ route('customerResponse') }}",
                            data: {
                                customerResponse: customerResponse,
                                ids: Array.from(selectedRows),
                                note: note,
                                customerEmail: customerEmail,
                                items: selectedItems,
                            },
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(response) {

                                if (response.success == true) {
                                    Swal.fire({
                                        title: "Success!",
                                        text: "Items have been submitted successfully.",
                                        icon: "success"
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire("Error", response.error || "Something went wrong!", "error");
                                }
                            },
                            error: function() {
                                Swal.fire("Error", "Server error occurred!", "error");
                            }
                        });
                    }
                });
            });
            
            
            

        });
    </script>




</body>

</html>