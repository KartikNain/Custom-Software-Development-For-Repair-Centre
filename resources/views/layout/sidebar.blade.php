@if(Auth::check() && (Auth::user()->role == 'admin' || Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))
<!-- Sidebar scroll-->
<div class="scroll-sidebar" id="sidebarMenu">
	<!-- Sidebar navigation-->
	<nav class="sidebar-nav">
		<ul id="sidebarnav" class="p-t-30 in">
			<li class="sidebar-item" id="Dashboard"> <a class="sidebar-link waves-effect waves-dark sidebar-link active" aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span></a></li>
			<li class="sidebar-item" id="ScrapList"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-recycle"></i><span class="hide-menu" >Scrap List</span></a></li>
			<li class="sidebar-item" id="ListItem"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-file-document-multiple-outline"></i><span class="hide-menu">Quote Repair</span></a></li>
			<li class="sidebar-item" id="CustomerItemList"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-briefcase-outline"></i><span class="hide-menu">Jobs</span></a></li>
			<li class="sidebar-item" id="customers_List"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-account-group-outline"></i><span class="hide-menu">Customer List</span></a></li>
			
			<li class="sidebar-item" id="speedyDepots">

                <a class="sidebar-link waves-effect waves-dark" href="">
                    <i class="mdi mdi-warehouse"></i>
                    <span class="hide-menu">Speedy Depots</span>
                    <i class="mdi mdi-chevron-down float-right toggle-icon"></i>
                </a>
            
                <ul class="first-level" style="display: none; padding-left: 20px;">
                    <li class="sidebar-item" id="addDepot">
                        <a href="" class="sidebar-link">
                            <i class="mdi mdi-plus-box-outline"></i>
                            <span class="hide-menu">Add Depot</span>
                            
                        </a>
                    </li>
                </ul>
            </li>
            
            <li class="sidebar-item" id="invoices"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-receipt-text-outline"></i><span class="hide-menu">Invoices</span></a></li>
            
            @if(Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk')
                <li class="sidebar-item" id="erpagEmailsPage">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false">
                        <i class="mdi mdi-email-newsletter"></i>
                        <span class="hide-menu">ERPAG Report's Emails</span>
                
                        <!-- ADD toggle-icon -->
                        <i class="mdi mdi-chevron-down float-right toggle-icon"></i>
                    </a>
            
                    <ul class="first-level" style="display: none; padding-left: 20px;">
                        <li class="sidebar-item" id="erpagSalesReportEmails">
                            <a href="" class="sidebar-link waves-effect waves-dark">
                                <i class="mdi mdi-email-outline"></i>
                                <span class="hide-menu">Sales Report's Emails</span>
                            </a>
                        </li>
                        <li class="sidebar-item" id="erpagSalesOrderEmails">
                            <a href="" class="sidebar-link waves-effect waves-dark">
                                <i class="mdi mdi-email-outline"></i>
                                <span class="hide-menu">Sales Order's Emails</span>
                            </a>
                        </li>
                    </ul>
                </li>
            
                <li class="sidebar-item" id="scriptRunTime">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false">
                        <i class="mdi mdi-clock-outline"></i>
                        <span class="hide-menu">Set Time</span>
                    </a>
                </li>
                
                
                <li class="sidebar-item" id="locationTargets">
                    
                    <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false">
                        <i class="mdi mdi-email-newsletter"></i>
                        <span class="hide-menu">Xero Location Targets</span>
                        <i class="mdi mdi-chevron-down float-right toggle-icon"></i>
                    </a>
                    
                    <ul class="first-level" style="display: none; padding-left: 20px;">
                        <li class="sidebar-item" id="xeroLocationTargets">
                            <a href="" class="sidebar-link waves-effect waves-dark">
                                <i class="mdi mdi-target"></i>
                                <span class="hide-menu">Set Locaton Target</span>
                            </a>
                        </li>
                        <li class="sidebar-item" id="locationTargetEmails">
                            <a href="" class="sidebar-link waves-effect waves-dark">
                                <i class="mdi mdi-email"></i>
                                <span class="hide-menu">Locaton Target's Emails</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

		</ul>
	</nav>
	<!-- End Sidebar navigation -->
</div>
<!-- End Sidebar scroll-->
@endif

@if(Auth::check() && Auth::user()->role == 'user' && Auth::user()->email != "phill.warren@utssalesandrepair.co.uk")

<div class="scroll-sidebar">
	<!-- Sidebar navigation-->
	<nav class="sidebar-nav">
		<ul id="sidebarnav" class="p-t-30 in">
			<li class="sidebar-item" id="Dashboard"> <a class="sidebar-link waves-effect waves-dark sidebar-link active" aria-expanded="false"><i class="mdi mdi-view-dashboard"></i><span class="hide-menu">Dashboard</span></a></li>
			<!--<li class="sidebar-item" id="ListItem"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-border-inside"></i><span class="hide-menu">List Item</span></a></li>-->
			<!--	<ul aria-expanded="false" class="collapse  first-level">-->
			<!--		<li class="sidebar-item"><a href="form-basic.html" class="sidebar-link"><i class="mdi mdi-note-outline"></i><span class="hide-menu"> Form Basic </span></a></li>-->
			<!--		<li class="sidebar-item"><a href="form-wizard.html" class="sidebar-link"><i class="mdi mdi-note-plus"></i><span class="hide-menu"> Form Wizard </span></a></li>-->
			<!--	</ul>-->
			<!--</li>-->
			
			<!--<li class="sidebar-item" id="AddItem"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-border-inside"></i><span class="hide-menu" data-toggle="modal" data-target="#exampleModal">Add Item</span></a></li>-->
			
			<li class="sidebar-item" id="speedyUploadeJobs"> <a class="sidebar-link waves-effect waves-dark sidebar-link" aria-expanded="false"><i class="mdi mdi-border-inside"></i><span class="hide-menu" data-toggle="modal" data-target="#exampleModal">Uploade Jobs</span></a></li>

                
                @if (session('journalNumber'))
                <div class="alert alert-success mt-3">
                <strong>Journal Number:</strong> {{ session('journalNumber') }}
                </div>
                @endif
		</ul>
	</nav>
	<!-- End Sidebar navigation -->
</div>

@endif



