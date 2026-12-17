
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B-REST POS | System Reset</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 18px;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #14532d;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header p {
            color: #64748b;
            margin-top: 8px;
        }

        .back-btn {
            display: inline-block;
            padding: 11px 17px;
            background: #14532d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .card {
            background: white;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 18px rgba(20, 83, 45, .06);
        }

        .card h2 {
            margin-top: 0;
            font-size: 20px;
        }

        .description {
            color: #64748b;
            line-height: 1.7;
        }

        .warning {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            padding: 16px;
            border-radius: 9px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .form-group {
            margin: 20px 0;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            max-width: 350px;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 18px;
            letter-spacing: 5px;
        }

        input:focus {
            outline: 2px solid #86efac;
            border-color: #15803d;
        }

        input.normal-input {
            letter-spacing: normal;
        }

        button {
            border: none;
            border-radius: 8px;
            padding: 14px 22px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .primary-btn {
            background: #15803d;
            color: white;
        }

        .primary-btn:hover {
            background: #166534;
        }

        .backup-btn {
            background: #1d4ed8;
            color: white;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #fef3c7;
            color: #92400e;
        }

        .status.ready {
            background: #dcfce7;
            color: #166534;
        }

        .reset-btn {
            background: #dc2626;
            color: white;
            width: 100%;
            max-width: 350px;
        }

        .reset-btn:hover {
            background: #991b1b;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 30px;
        }

        ul {
            padding-left: 22px;
        }

        li {
            margin-bottom: 7px;
        }

        @media(max-width: 600px) {
            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 19px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>System Reset Centre</h1>
            <p>Secure database backup and owner handover</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="warning">
        <strong>Important security notice</strong><br>
        This area is reserved for administrators. The final business reset
        will permanently remove selected business records. A successful
        database backup must be created first.
        <br><br>
        <strong>Nothing is deleted by PIN verification or backup creation.</strong>
    </div>

    <!-- STEP 1: PIN VERIFICATION -->

    <div class="card">

        <h2>Step 1: Verify Administrator PIN</h2>

        <p class="description">
            Enter your four-digit System Reset PIN to unlock the backup
            operation. This PIN is separate from your login password.
        </p>

        @if($pinConfigured)

            <span class="status">PIN configured</span>

            <form method="POST"
                  action="{{ route('system-reset.verify-pin') }}">

                @csrf

                <div class="form-group">
                    <label for="reset_pin">Four-digit administrator PIN</label>

                    <input
                        type="password"
                        id="reset_pin"
                        name="reset_pin"
                        maxlength="4"
                        minlength="4"
                        pattern="[0-9]{4}"
                        inputmode="numeric"
                        autocomplete="off"
                        placeholder="••••"
                        required
                    >

                    @error('reset_pin')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="primary-btn">
                    VERIFY PIN
                </button>

            </form>

        @else

            <div class="warning">
                No System Reset PIN has been configured.
                Visit Settings and create your four-digit PIN first.
            </div>

        @endif

    </div>

    <!-- STEP 2: DATABASE BACKUP -->

    <div class="card">

        <h2>Step 2: Create Database Backup</h2>

        <p class="description">
            Create a fresh SQL backup of your complete B-REST POS database.
            This backup will be stored inside the application's private
            storage folder.
        </p>

        @if($backupReady)

            <span class="status ready">PIN verified</span>

            <form method="POST"
                  action="{{ route('system-reset.backup') }}"
                  style="margin-top:20px;">

                @csrf

                <button type="submit"
                        class="backup-btn"
                        onclick="return confirm('Create a fresh database backup now?');">
                    CREATE DATABASE BACKUP
                </button>

            </form>

        @else

            <span class="status">
                PIN verification required
            </span>

        @endif

        @error('backup')
            <div class="error">{{ $message }}</div>
        @enderror

    </div>

    <!-- STEP 3: FINAL BUSINESS RESET -->

    <div class="card">

        <h2>Step 3: Final Business Reset</h2>

        <p class="description">
            Prepare B-REST POS for the shop owner to begin using the
            system with fresh business records.
        </p>

        <div class="warning">

            <strong>Permanent operation — please read carefully.</strong>

            <br><br>

            This operation will permanently delete:

            <ul>
                <li>All products and inventory records</li>
                <li>All sales and sale items</li>
                <li>All customers</li>
                <li>All stock movement history</li>
                <li>All user accounts except the currently logged-in Admin</li>
            </ul>

            <strong>The following will be preserved:</strong>

            <ul>
                <li>Your current Admin account and login</li>
                <li>Shop settings and four-digit reset PIN</li>
                <li>Database tables and migrations</li>
                <li>All B-REST POS application code and functionality</li>
                <li>Existing SQL backup files</li>
            </ul>

            A verified PIN, successful backup and current Admin password
            are required before the final reset can proceed.

        </div>

        @if($backupCreated && $backupReady)

            <span class="status ready">
                Backup available and PIN verified
            </span>

            <form method="POST"
                  action="{{ route('system-reset.perform') }}"
                  style="margin-top:20px;">

                @csrf

                <div class="form-group">

                    <label for="current_password">
                        Current Admin login password
                    </label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        class="normal-input"
                        autocomplete="current-password"
                        placeholder="Enter Admin password"
                        required
                    >

                    @error('current_password')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="confirmation">
                        Type RESET B-REST POS to confirm
                    </label>

                    <input
                        type="text"
                        id="confirmation"
                        name="confirmation"
                        class="normal-input"
                        placeholder="RESET B-REST POS"
                        autocomplete="off"
                        required
                    >

                    @error('confirmation')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="reset-btn"
                    onclick="return confirm('FINAL WARNING: This permanently deletes the test business records and all other user accounts. Continue only when you are ready to hand over the system.');"
                >
                    PERFORM FINAL BUSINESS RESET
                </button>

            </form>

        @elseif(!$backupCreated)

            <span class="status">
                A successful backup is required
            </span>

            <p class="description">
                Complete Step 2 first. The final reset will remain locked
                until a valid backup exists.
            </p>

        @else

            <span class="status">
                PIN verification required
            </span>

            <p class="description">
                Verify your four-digit PIN again before proceeding.
            </p>

        @endif

    </div>

    <div class="footer">
        B-REST POS &middot; Provision Center Management
    </div>

</div>

</body>
</html>
