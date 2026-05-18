@extends('layout.app')

@section('content')
@if(Auth::check() && (Auth::user()->email == 'phill.warren@utssalesandrepair.co.uk'))

<div class="container-fluid" id="scriptRunTime">
    <div class="card shadow-sm rounded-3">
        <div class="card-body">

            @php
                $shedule  = $sheduledTime->first();
                $shedule2 = $sheduledTime2->first();
                $shedule_locationTarget = $sheduled_locationTarget->first();
            @endphp

            <div class="text-center p-3 mb-4">
                <h4 class="mb-0"><i class="mdi mdi-clock-outline me-2"></i>Scheduled Time Settings</h4>
            </div>

            <div class="row g-4">

                <!-- ===== FORM 1 : Sales Report Schedule ===== -->
                <div class="col-12 col-md-6">
                    <div class="card border-primary shadow-sm h-100">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <h5 class="mb-0"><i class="mdi mdi-file-chart-outline me-2"></i>Sales Report Schedule</h5>
                        </div>
                        <div class="card-body">
                            <form id="setSchedule">
                                @csrf
                                <input type="hidden" name="type" value="sales_report">
                                <!-- Minute -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Minute</label>
                                    <select name="minute" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule) && $shedule->minuts == '*' ? 'selected' : '' }}>Every Minute (*)</option>
                                        @for($i = 0; $i <= 59; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule) && $shedule->minuts == $i ? 'selected' : '' }}>
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Hour -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Hour</label>
                                    <select name="hour" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule) && $shedule->hours == '*' ? 'selected' : '' }}>Every Hour (*)</option>
                                        @for($i = 0; $i <= 23; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule) && $shedule->hours == $i ? 'selected' : '' }}>
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Day -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Day</label>
                                    <select name="day" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule) && $shedule->day == '*' ? 'selected' : '' }}>Every Day (*)</option>
                                        @for($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule) && $shedule->day == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Month -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Month</label>
                                    <select name="month" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule) && $shedule->month == '*' ? 'selected' : '' }}>Every Month (*)</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule) && $shedule->month == $i ? 'selected' : '' }}>
                                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Weekday -->
                                <div class="form-group mb-4">
                                    <label class="fw-semibold">Weekday</label>
                                    <select name="weekday" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule) && $shedule->weekday == '*' ? 'selected' : '' }}>Every Weekday (*)</option>
                                        <option value="0" {{ isset($shedule) && $shedule->weekday == '0' ? 'selected' : '' }}>Sunday</option>
                                        <option value="1" {{ isset($shedule) && $shedule->weekday == '1' ? 'selected' : '' }}>Monday</option>
                                        <option value="2" {{ isset($shedule) && $shedule->weekday == '2' ? 'selected' : '' }}>Tuesday</option>
                                        <option value="3" {{ isset($shedule) && $shedule->weekday == '3' ? 'selected' : '' }}>Wednesday</option>
                                        <option value="4" {{ isset($shedule) && $shedule->weekday == '4' ? 'selected' : '' }}>Thursday</option>
                                        <option value="5" {{ isset($shedule) && $shedule->weekday == '5' ? 'selected' : '' }}>Friday</option>
                                        <option value="6" {{ isset($shedule) && $shedule->weekday == '6' ? 'selected' : '' }}>Saturday</option>
                                    </select>
                                </div>

                                <div class="d-grid">
                                    @if($sheduledTime->isEmpty())
                                        <button type="submit" class="btn btn-primary">
                                            <i class="mdi mdi-content-save me-1"></i> Save Schedule
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-warning">
                                            <i class="mdi mdi-update me-1"></i> Update Schedule
                                        </button>
                                    @endif
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- ===== FORM 2 : Sales Order Schedule ===== -->
                <div class="col-12 col-md-6">
                    <div class="card border-success shadow-sm h-100">
                        <div class="card-header bg-success text-white text-center py-3">
                            <h5 class="mb-0"><i class="mdi mdi-cart-outline me-2"></i>Sales Order Schedule</h5>
                        </div>
                        <div class="card-body">
                            <form id="setSchedule2">
                                @csrf
                                <input type="hidden" name="type" value="sales_order">
                                <!-- Minute -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Minute</label>
                                    <select name="minute" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule2) && $shedule2->minuts == '*' ? 'selected' : '' }}>Every Minute (*)</option>
                                        @for($i = 0; $i <= 59; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule2) && $shedule2->minuts == $i ? 'selected' : '' }}>
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Hour -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Hour</label>
                                    <select name="hour" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule2) && $shedule2->hours == '*' ? 'selected' : '' }}>Every Hour (*)</option>
                                        @for($i = 0; $i <= 23; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule2) && $shedule2->hours == $i ? 'selected' : '' }}>
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Day -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Day</label>
                                    <select name="day" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule2) && $shedule2->day == '*' ? 'selected' : '' }}>Every Day (*)</option>
                                        @for($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule2) && $shedule2->day == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Month -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Month</label>
                                    <select name="month" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule2) && $shedule2->month == '*' ? 'selected' : '' }}>Every Month (*)</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule2) && $shedule2->month == $i ? 'selected' : '' }}>
                                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Weekday -->
                                <div class="form-group mb-4">
                                    <label class="fw-semibold">Weekday</label>
                                    <select name="weekday" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule2) && $shedule2->weekday == '*' ? 'selected' : '' }}>Every Weekday (*)</option>
                                        <option value="0" {{ isset($shedule2) && $shedule2->weekday == '0' ? 'selected' : '' }}>Sunday</option>
                                        <option value="1" {{ isset($shedule2) && $shedule2->weekday == '1' ? 'selected' : '' }}>Monday</option>
                                        <option value="2" {{ isset($shedule2) && $shedule2->weekday == '2' ? 'selected' : '' }}>Tuesday</option>
                                        <option value="3" {{ isset($shedule2) && $shedule2->weekday == '3' ? 'selected' : '' }}>Wednesday</option>
                                        <option value="4" {{ isset($shedule2) && $shedule2->weekday == '4' ? 'selected' : '' }}>Thursday</option>
                                        <option value="5" {{ isset($shedule2) && $shedule2->weekday == '5' ? 'selected' : '' }}>Friday</option>
                                        <option value="6" {{ isset($shedule2) && $shedule2->weekday == '6' ? 'selected' : '' }}>Saturday</option>
                                    </select>
                                </div>

                                <div class="d-grid">
                                    @if(!isset($shedule2))
                                        <button type="submit" class="btn btn-success">
                                            <i class="mdi mdi-content-save me-1"></i> Save Schedule
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-warning">
                                            <i class="mdi mdi-update me-1"></i> Update Schedule
                                        </button>
                                    @endif
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <!-- ===== END FORM 2 ===== -->
                
                
                
                <!-- ===== FORM 3 : Xero Invoices Loaction Target Shedule ===== -->
                <div class="col-12 col-md-6">
                    <div class="card border-success shadow-sm h-100">
                        <div class="card-header bg-success text-white text-center py-3">
                            <h5 class="mb-0"><i class="mdi mdi-calendar-clock me-2"></i>Xero Location Target Shedule</h5>
                        </div>
                        <div class="card-body">
                            <form id="setSchedule_LocationTarget">
                                @csrf
                                <input type="hidden" name="type" value="location_target">
                                <!-- Minute -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Minute</label>
                                    <select name="minute" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule_locationTarget) && $shedule_locationTarget->minuts == '*' ? 'selected' : '' }}>Every Minute (*)</option>
                                        @for($i = 0; $i <= 59; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule_locationTarget) && $shedule_locationTarget->minuts == $i ? 'selected' : '' }}>
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Hour -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Hour</label>
                                    <select name="hour" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule_locationTarget) && $shedule_locationTarget->hours == '*' ? 'selected' : '' }}>Every Hour (*)</option>
                                        @for($i = 0; $i <= 23; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule_locationTarget) && $shedule_locationTarget->hours == $i ? 'selected' : '' }}>
                                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Day -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Day</label>
                                    <select name="day" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule_locationTarget) && $shedule_locationTarget->day == '*' ? 'selected' : '' }}>Every Day (*)</option>
                                        @for($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule_locationTarget) && $shedule_locationTarget->day == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Month -->
                                <div class="form-group mb-3">
                                    <label class="fw-semibold">Month</label>
                                    <select name="month" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule_locationTarget) && $shedule_locationTarget->month == '*' ? 'selected' : '' }}>Every Month (*)</option>
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ isset($shedule_locationTarget) && $shedule_locationTarget->month == $i ? 'selected' : '' }}>
                                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Weekday -->
                                <div class="form-group mb-4">
                                    <label class="fw-semibold">Weekday</label>
                                    <select name="weekday" class="form-control" required>
                                        <option value="">-- Select --</option>
                                        <option value="*" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '*' ? 'selected' : '' }}>Every Weekday (*)</option>
                                        <option value="0" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '0' ? 'selected' : '' }}>Sunday</option>
                                        <option value="1" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '1' ? 'selected' : '' }}>Monday</option>
                                        <option value="2" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '2' ? 'selected' : '' }}>Tuesday</option>
                                        <option value="3" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '3' ? 'selected' : '' }}>Wednesday</option>
                                        <option value="4" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '4' ? 'selected' : '' }}>Thursday</option>
                                        <option value="5" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '5' ? 'selected' : '' }}>Friday</option>
                                        <option value="6" {{ isset($shedule_locationTarget) && $shedule_locationTarget->weekday == '6' ? 'selected' : '' }}>Saturday</option>
                                    </select>
                                </div>

                                <div class="d-grid">
                                    @if(!isset($shedule2))
                                        <button type="submit" class="btn btn-success">
                                            <i class="mdi mdi-content-save me-1"></i> Save Schedule
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-warning">
                                            <i class="mdi mdi-update me-1"></i> Update Schedule
                                        </button>
                                    @endif
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <!-- ===== END FORM 3 ===== -->

            </div>
        </div>
    </div>
</div>
@else
<script>
    window.location.href = "{{ url('/login') }}";
</script>
@endif
@endsection
