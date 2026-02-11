<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate</title>
    <style>
        @page { margin: 22px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; }

        .certificate {
            border: 10px solid #111;
            padding: 38px;
            height: 100%;
            box-sizing: border-box;
        }

        .title {
            text-align: center;
            letter-spacing: 3px;
            font-weight: 700;
            font-size: 28px;
            text-transform: uppercase;
        }

        .subtitle {
            text-align: center;
            margin-top: 10px;
            color: #444;
            font-size: 14px;
        }

        .name {
            text-align: center;
            font-size: 44px;
            font-weight: 800;
            margin: 22px 0 8px;
        }

        .course {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            margin-top: 6px;
        }

        .desc {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #333;
            line-height: 1.6;
        }

        .details {
            margin-top: 26px;
            margin-bottom: 26px;
            border: 1px solid #ddd;
            padding: 14px;
            background: #f7f7f7;
        }

        .details-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #333;
        }

        table.details-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table.details-table td {
            padding: 8px 8px;
            vertical-align: top;
            background: #fff;
            border: 1px solid #e5e5e5;
        }

        .key {
            color: #666;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .val {
            font-weight: 700;
            color: #111;
            margin-top: 4px;
        }

        .sigline {
            font-weight: 700;
            color: #111;
            margin-top: 10px;
            letter-spacing: 1px;
        }

        table.meta {
            width: 100%;
            margin-top: 18px;
            border-collapse: collapse;
        }

        table.meta td {
            width: 33.33%;
            vertical-align: top;
            padding: 12px;
            border: 1px solid #e5e5e5;
            background: #fff;
        }

        .label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .value {
            font-size: 13px;
            margin-top: 6px;
            font-weight: 700;
            color: #111;
        }

        .meta-alt td {
            background: #f7f7f7;
        }

        .footer {
            margin-top: 18px;
            font-size: 11px;
            color: #666;
            text-align: center;
        }

        .verify {
            word-break: break-all;
        }
    </style>
</head>
<body>
<div class="certificate">
    <div class="title">Certificate of Completion</div>

    <div class="subtitle">This is to certify that</div>
    <div class="name">{{ $studentInfo['full_name'] ?? ($student->name ?? '-') }}</div>

    <div class="subtitle">has successfully completed the course</div>
    <div class="course">{{ $course->title ?? $course->name }}</div>

    <div class="desc">
        The student has fulfilled all required coursework, assessments, and participation criteria.
    </div>

    {{-- Student details (styled like your UI cards) --}}
    <div class="details">
        <div class="details-title">Student Details</div>

        <table class="details-table">
            <tr>
                <td>
                    <div class="key">Student ID</div>
                    <div class="val">{{ $studentInfo['student_id'] ?? '-' }}</div>
                </td>
                <td>
                    <div class="key">Email</div>
                    <div class="val">{{ $studentInfo['email'] ?? '-' }}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="key">Gender</div>
                    <div class="val">{{ $studentInfo['gender'] ?? '-' }}</div>
                </td>
                <td>
                    <div class="key">Phone</div>
                    <div class="val">{{ $studentInfo['phone'] ?? '-' }}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="key">Date of Birth</div>
                    <div class="val">{{ $studentInfo['dob'] ?? '-' }}</div>
                </td>
                <td>
                    <div class="key">Signature</div>
                    <div class="sigline">__________________________________________________</div>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="key">Address</div>
                    <div class="val">{{ $studentInfo['address'] ?? '-' }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- Certificate meta (row 1) --}}
    <table class="meta">
        <tr>
            <td>
                <div class="label">Date of Completion</div>
                <div class="value">{{ $completionDate }}</div>
            </td>
            <td>
                <div class="label">Certificate No</div>
                <div class="value">{{ $certificateId }}</div>
            </td>
            <td>
                <div class="label">Authorized By</div>
                <div class="value">{{ $authorizedBy }}</div>
            </td>
        </tr>
    </table>

    {{-- Extra (optional) like your page (row 2) --}}
    <table class="meta meta-alt">
        <tr>
            <td>
                <div class="label">Issued At</div>
                <div class="value">{{ $certificateIssuedAt ?? now()->format('M d, Y h:i A') }}</div>
            </td>
            <td>
                <div class="label">Completed By (User ID)</div>
                <div class="value">{{ $completedById ?? '—' }}</div>
            </td>
            <td>
                <div class="label">Issuer</div>
                <div class="value">{{ $issuerName }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Verification: <span class="verify">{{ $verifyUrl }}</span>
    </div>
</div>
</body>
</html>
