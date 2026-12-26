@extends('layouts.admin')

@section('title', 'Database & File Backup Management')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.settings.index') }}">Settings</a></div>
        <div class="breadcrumb-item active">Backups</div>
    </div>
@endsection

@section('main-content')
    <!-- Top Statistics Overview -->
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary">
                    <i class="fas fa-database text-white"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Total Backups</h4>
                    </div>
                    <div class="card-body">
                        {{ $stats['total_backups'] }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-info">
                    <i class="fas fa-hdd text-white"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Storage Used</h4>
                    </div>
                    <div class="card-body">
                        {{ $stats['total_size_formatted'] }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success">
                    <i class="fas fa-history text-white"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Newest Backup</h4>
                    </div>
                    <div class="card-body" style="font-size: 14px;">
                        @if ($stats['newest_backup'])
                            {{ $stats['newest_backup']['age_human'] }}
                        @else
                            <span class="text-muted font-weight-normal">None yet</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon {{ $stats['is_reachable'] ? 'bg-warning' : 'bg-danger' }}">
                    <i class="fas fa-shield-alt text-white"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4>Disk Status</h4>
                    </div>
                    <div class="card-body" style="font-size: 14px;">
                        @if ($stats['is_reachable'])
                            <span class="text-success"><i class="fas fa-check-circle"></i> Ready ({{ $stats['disk_name'] }})</span>
                        @else
                            <span class="text-danger"><i class="fas fa-times-circle"></i> Unreachable</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Last Backup Status Notification Banner -->
    @if (!empty($settings['last_backup_at']))
        <div class="alert {{ ($settings['last_backup_status'] ?? '') === 'success' ? 'alert-success' : 'alert-danger' }} alert-has-icon alert-dismissible show fade">
            <div class="alert-icon">
                <i class="fas {{ ($settings['last_backup_status'] ?? '') === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
            </div>
            <div class="alert-body">
                <button class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
                <div class="alert-title">
                    Last Backup Run ({{ \Carbon\Carbon::parse($settings['last_backup_at'])->format('M d, Y · h:i A') }} - {{ \Carbon\Carbon::parse($settings['last_backup_at'])->diffForHumans() }})
                </div>
                {{ $settings['last_backup_message'] ?? 'Backup operation finished.' }}
            </div>
        </div>
    @endif

    <div class="row">
        <!-- Backups List Table Column -->
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header justify-content-between align-items-center">
                    <h4>
                        <i class="fas fa-archive text-primary mr-2"></i> Available Backup Archives
                    </h4>
                    <div class="card-header-action d-flex align-items-center flex-wrap gap-2">
                        <button type="button" class="btn btn-primary mr-2" data-toggle="modal" data-target="#createBackupModal">
                            <i class="fas fa-plus-circle mr-1"></i> Create Backup
                        </button>
                        <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#cleanBackupModal" {{ $backups->isEmpty() ? 'disabled' : '' }}>
                            <i class="fas fa-broom mr-1"></i> Clean Old Backups
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($backups->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>File Name</th>
                                        <th>Type</th>
                                        <th>Size</th>
                                        <th>Created Date</th>
                                        <th class="text-right" style="width: 140px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($backups as $index => $backup)
                                        <tr>
                                            <td class="font-weight-bold text-muted">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-archive fa-2x text-primary mr-3"></i>
                                                    <div>
                                                        <div class="font-weight-600 text-dark">{{ $backup->file_name }}</div>
                                                        <small class="text-muted">{{ $backup->path }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if (str_contains(strtolower($backup->file_name), 'db') || $backup->size_bytes < 1000000)
                                                    <span class="badge badge-info"><i class="fas fa-database mr-1"></i> Database</span>
                                                @else
                                                    <span class="badge badge-success"><i class="fas fa-folder-open mr-1"></i> Full Archive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-light font-weight-bold">{{ $backup->size_formatted }}</span>
                                            </td>
                                            <td>
                                                <div>{{ $backup->date_formatted }}</div>
                                                <small class="text-muted"><i class="far fa-clock mr-1"></i>{{ $backup->age_human }}</small>
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('admin.backups.download', $backup->file_name) }}"
                                                   class="btn btn-sm btn-primary mr-1"
                                                   title="Download Backup"
                                                   data-toggle="tooltip">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger btn-delete-backup"
                                                        data-filename="{{ $backup->file_name }}"
                                                        data-url="{{ route('admin.backups.destroy', $backup->file_name) }}"
                                                        title="Delete Backup"
                                                        data-toggle="tooltip">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-box-open fa-4x text-muted" style="opacity: 0.5;"></i>
                            </div>
                            <h5 class="text-muted">No Backups Created Yet</h5>
                            <p class="text-muted max-w-sm mx-auto mb-4" style="max-width: 450px;">
                                You have not generated any system or database backups yet. Create your first backup now to safeguard your platform data.
                            </p>
                            <button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#createBackupModal">
                                <i class="fas fa-plus-circle mr-1"></i> Create Your First Backup
                            </button>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-whitesmoke text-muted small d-flex justify-content-between align-items-center">
                    <span>Target Database: <strong>{{ $stats['db_name'] }}</strong> ({{ $stats['db_connection'] }})</span>
                    <span>Storage Disk: <strong>{{ $stats['disk_name'] }}</strong></span>
                </div>
            </div>

            <!-- Command Line & Shared Hosting Cron Guide Card -->
            <div class="card">
                <div class="card-header justify-content-between align-items-center">
                    <h4><i class="fas fa-clock text-info mr-2"></i> Cron Job &amp; Shared Hosting Webhook Setup</h4>
                    <a href="{{ route('admin.settings.cron_setup') }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-cog mr-1"></i> Cron Settings
                    </a>
                </div>
                <div class="card-body">
                    <!-- Nav Tabs for Cron Types -->
                    <ul class="nav nav-pills mb-3" id="cronTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="shared-tab" data-toggle="pill" href="#shared-cron" role="tab">
                                <i class="fas fa-globe mr-1"></i> Shared Hosting (cPanel / Web Cron)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="vps-tab" data-toggle="pill" href="#vps-cron" role="tab">
                                <i class="fas fa-server mr-1"></i> VPS / CLI Crontab
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="cli-tab" data-toggle="pill" href="#cli-commands" role="tab">
                                <i class="fas fa-terminal mr-1"></i> Artisan Commands
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content" id="cronTabContent">
                        <!-- Shared Hosting Tab -->
                        <div class="tab-pane fade show active" id="shared-cron" role="tabpanel">
                            <p class="text-muted mb-2 small">
                                For shared hosting (cPanel / Plesk) or free online cron services (e.g. <em>cron-job.org</em>), use either of the URL-based cron commands below (runs every minute or on your preferred schedule):
                            </p>

                            <!-- cPanel Curl Command -->
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark mb-1">
                                    <i class="fas fa-terminal text-primary mr-1"></i> cPanel Cron Job Command (curl):
                                </label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light font-monospace small" readonly
                                           id="cron-cmd-curl"
                                           value="* * * * * curl -s &quot;{{ route('cron.run') }}?key={{ $cronKey }}&quot; >> /dev/null 2>&1">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary btn-copy-cron" type="button" data-target="#cron-cmd-curl">
                                            <i class="fas fa-copy mr-1"></i> Copy
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Direct Webhook URL -->
                            <div class="form-group mb-3">
                                <label class="font-weight-bold small text-dark mb-1">
                                    <i class="fas fa-link text-success mr-1"></i> Direct Scheduler Webhook URL (cron-job.org / EasyCron):
                                </label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light font-monospace small" readonly
                                           id="cron-url-general"
                                           value="{{ route('cron.run') }}?key={{ $cronKey }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-copy-cron" type="button" data-target="#cron-url-general">
                                            <i class="fas fa-copy mr-1"></i> Copy URL
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Direct Backup Trigger URL -->
                            <div class="form-group mb-0">
                                <label class="font-weight-bold small text-dark mb-1">
                                    <i class="fas fa-database text-info mr-1"></i> Direct Database Backup URL (Runs DB backup on hit):
                                </label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light font-monospace small" readonly
                                           id="cron-url-backup"
                                           value="{{ route('cron.backup') }}?key={{ $cronKey }}&type=db">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary btn-copy-cron" type="button" data-target="#cron-url-backup">
                                            <i class="fas fa-copy mr-1"></i> Copy URL
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- VPS / CLI Tab -->
                        <div class="tab-pane fade" id="vps-cron" role="tabpanel">
                            <p class="text-muted mb-2 small">
                                If you have full server / SSH crontab access on a VPS or Dedicated server (Ubuntu, CentOS, etc.), add this single line to your server's crontab (<code>crontab -e</code>):
                            </p>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control bg-light font-monospace small" readonly
                                       id="cron-cmd-vps"
                                       value="* * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1">
                                <div class="input-group-append">
                                    <button class="btn btn-primary btn-copy-cron" type="button" data-target="#cron-cmd-vps">
                                        <i class="fas fa-copy mr-1"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted">
                                This triggers all scheduled events (automated daily/weekly database backups, live class reminders, and cleanups) when they become due.
                            </small>
                        </div>

                        <!-- CLI Commands Tab -->
                        <div class="tab-pane fade" id="cli-commands" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-2 bg-light">
                                        <small class="text-muted d-block font-weight-bold">Run Database Backup:</small>
                                        <code>php artisan backup:run --only-db</code>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-2 bg-light">
                                        <small class="text-muted d-block font-weight-bold">Run Full Backup (Files + DB):</small>
                                        <code>php artisan backup:run</code>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-2 bg-light">
                                        <small class="text-muted d-block font-weight-bold">Clean Old Backups:</small>
                                        <code>php artisan backup:clean</code>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="border rounded p-2 bg-light">
                                        <small class="text-muted d-block font-weight-bold">View Backup Status List:</small>
                                        <code>php artisan backup:list</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Automated Backup Settings & Configuration Column -->
        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-sliders-h text-primary mr-2"></i> Automated Backup Settings</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.backups.settings.update') }}" method="POST">
                        @csrf

                        <!-- Enable Auto Backup Switch -->
                        <div class="form-group mb-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="auto_backup_enabled"
                                       name="auto_backup_enabled"
                                       value="1"
                                       {{ !empty($settings['auto_backup_enabled']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="auto_backup_enabled">
                                    Enable Scheduled Backups
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Automatically triggers background backups via the Laravel scheduler.
                            </small>
                        </div>

                        <!-- Schedule Frequency -->
                        <div class="form-group">
                            <label for="frequency" class="font-weight-bold">Schedule Frequency</label>
                            <select name="frequency" id="frequency" class="form-control">
                                <option value="daily" {{ ($settings['frequency'] ?? 'daily') === 'daily' ? 'selected' : '' }}>
                                    Daily (Every night at 01:00 AM)
                                </option>
                                <option value="weekly" {{ ($settings['frequency'] ?? '') === 'weekly' ? 'selected' : '' }}>
                                    Weekly (Every Sunday at 01:00 AM)
                                </option>
                                <option value="monthly" {{ ($settings['frequency'] ?? '') === 'monthly' ? 'selected' : '' }}>
                                    Monthly (1st of each month at 01:00 AM)
                                </option>
                            </select>
                        </div>

                        <!-- Backup Type -->
                        <div class="form-group">
                            <label for="backup_type" class="font-weight-bold">Backup Scope</label>
                            <select name="backup_type" id="backup_type" class="form-control">
                                <option value="db" {{ ($settings['backup_type'] ?? 'db') === 'db' ? 'selected' : '' }}>
                                    Database Only (Fast &amp; Recommended)
                                </option>
                                <option value="full" {{ ($settings['backup_type'] ?? '') === 'full' ? 'selected' : '' }}>
                                    Full Backup (Database + Uploaded Files)
                                </option>
                                <option value="files" {{ ($settings['backup_type'] ?? '') === 'files' ? 'selected' : '' }}>
                                    Files Only
                                </option>
                            </select>
                        </div>

                        <!-- Auto Cleanup -->
                        <div class="form-group mb-4">
                            <div class="custom-control custom-switch">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="auto_cleanup_enabled"
                                       name="auto_cleanup_enabled"
                                       value="1"
                                       {{ !empty($settings['auto_cleanup_enabled']) ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="auto_cleanup_enabled">
                                    Auto Clean Old Backups
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Automatically delete older archives based on retention rules (keeps daily for 16 days, weekly for 8 weeks).
                            </small>
                        </div>

                        <hr>

                        <!-- Notification Email -->
                        <div class="form-group">
                            <label for="notification_email" class="font-weight-bold">Notification Email</label>
                            <input type="email"
                                   name="notification_email"
                                   id="notification_email"
                                   class="form-control"
                                   value="{{ $settings['notification_email'] ?? '' }}"
                                   placeholder="admin@example.com">
                            <small class="form-text text-muted">Leave empty to disable email notifications.</small>
                        </div>

                        <!-- Notification Options -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="notify_on_failure"
                                       name="notify_on_failure"
                                       value="1"
                                       {{ !empty($settings['notify_on_failure']) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="notify_on_failure">
                                    Send alert on backup failure
                                </label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox"
                                       class="custom-control-input"
                                       id="notify_on_success"
                                       name="notify_on_success"
                                       value="1"
                                       {{ !empty($settings['notify_on_success']) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="notify_on_success">
                                    Send email on backup success
                                </label>
                            </div>
                        </div>

                        <hr>

                        <!-- MySQL Dump Binary Path -->
                        <div class="form-group">
                            <label for="dump_binary_path" class="font-weight-bold">MySQL Dump Binary Path (Optional)</label>
                            <input type="text"
                                   name="dump_binary_path"
                                   id="dump_binary_path"
                                   class="form-control"
                                   value="{{ $settings['dump_binary_path'] ?? '' }}"
                                   placeholder="/usr/local/bin or /usr/bin">
                            <small class="form-text text-muted">
                                @if ($stats['dump_binary_exists'])
                                    <span class="text-success"><i class="fas fa-check-circle"></i> mysqldump binary detected at configured path.</span>
                                @else
                                    Path to directory containing `mysqldump` if not in standard server PATH.
                                @endif
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg mt-4">
                            <i class="fas fa-save mr-1"></i> Save Configuration
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Backup Modal -->
    <div class="modal fade" id="createBackupModal" tabindex="-1" role="dialog" aria-labelledby="createBackupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.backups.create') }}" method="POST" id="createBackupForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="createBackupModalLabel">
                            <i class="fas fa-database text-primary mr-2"></i> Create New Backup
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-4">
                            Select the type of backup you would like to generate now:
                        </p>

                        <div class="list-group">
                            <label class="list-group-item list-group-item-action d-flex align-items-center mb-2 border rounded cursor-pointer">
                                <input type="radio" name="backup_type" value="db" checked class="mr-3">
                                <div>
                                    <div class="font-weight-bold text-dark">
                                        <i class="fas fa-database text-primary mr-1"></i> Database Only (Recommended)
                                    </div>
                                    <small class="text-muted">Dumps all tables, courses, users, and settings. Fast and lightweight.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action d-flex align-items-center mb-2 border rounded cursor-pointer">
                                <input type="radio" name="backup_type" value="full" class="mr-3">
                                <div>
                                    <div class="font-weight-bold text-dark">
                                        <i class="fas fa-layer-group text-success mr-1"></i> Full System Backup
                                    </div>
                                    <small class="text-muted">Includes database dump and uploaded media files. Takes longer to create.</small>
                                </div>
                            </label>

                            <label class="list-group-item list-group-item-action d-flex align-items-center border rounded cursor-pointer">
                                <input type="radio" name="backup_type" value="files" class="mr-3">
                                <div>
                                    <div class="font-weight-bold text-dark">
                                        <i class="fas fa-folder text-warning mr-1"></i> Application Files Only
                                    </div>
                                    <small class="text-muted">Archives public assets, branding, and attachments without database dump.</small>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer bg-whitesmoke">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="btnSubmitBackup">
                            <i class="fas fa-play mr-1"></i> Start Backup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Clean Backups Confirmation Modal -->
    <div class="modal fade" id="cleanBackupModal" tabindex="-1" role="dialog" aria-labelledby="cleanBackupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.backups.clean') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="cleanBackupModalLabel">
                            <i class="fas fa-broom text-danger mr-2"></i> Clean Old Backups
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Are you sure you want to run the automated backup cleanup?</p>
                        <p class="text-muted small mb-0">
                            This will purge outdated backup archives according to the configured retention policy to free up storage space. Your most recent backups will always be preserved safely.
                        </p>
                    </div>
                    <div class="modal-footer bg-whitesmoke">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash-alt mr-1"></i> Run Cleanup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Single Backup Confirmation Modal -->
    <div class="modal fade" id="deleteBackupModal" tabindex="-1" role="dialog" aria-labelledby="deleteBackupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form method="POST" id="deleteBackupForm">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteBackupModalLabel">
                            <i class="fas fa-exclamation-triangle text-danger mr-2"></i> Delete Backup Archive
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-2">Are you sure you want to permanently delete this backup file?</p>
                        <div class="p-2 bg-light rounded text-dark font-weight-bold text-break" id="deleteBackupFileName"></div>
                        <p class="text-danger small mt-2 mb-0">
                            <i class="fas fa-info-circle mr-1"></i> This action cannot be undone.
                        </p>
                    </div>
                    <div class="modal-footer bg-whitesmoke">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-1"></i> Confirm Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Handle single backup deletion modal
        $('.btn-delete-backup').on('click', function () {
            var fileName = $(this).data('filename');
            var url = $(this).data('url');

            $('#deleteBackupFileName').text(fileName);
            $('#deleteBackupForm').attr('action', url);
            $('#deleteBackupModal').modal('show');
        });

        // Loading spinner state when creating backup
        $('#createBackupForm').on('submit', function () {
            var btn = $('#btnSubmitBackup');
            btn.prop('disabled', true);
            btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Creating Backup...');
        });

        // Copy button handler for cron commands and webhook URLs
        $('.btn-copy-cron').on('click', function () {
            var targetSelector = $(this).data('target');
            var input = $(targetSelector);
            var btn = $(this);
            var originalHtml = btn.html();

            if (input.length) {
                var textToCopy = input.val();
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(textToCopy).then(function () {
                        btn.html('<i class="fas fa-check text-success mr-1"></i> Copied!');
                        setTimeout(function () { btn.html(originalHtml); }, 2000);
                    });
                } else {
                    input.select();
                    document.execCommand('copy');
                    btn.html('<i class="fas fa-check text-success mr-1"></i> Copied!');
                    setTimeout(function () { btn.html(originalHtml); }, 2000);
                }
            }
        });
    });
</script>
@endpush
