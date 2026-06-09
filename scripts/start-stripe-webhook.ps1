$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$envPath = Join-Path $projectRoot '.env'
$stripePath = Join-Path $projectRoot '.tools\stripe\stripe.exe'
$stdoutPath = Join-Path $projectRoot 'storage\logs\stripe-listen.log'
$stderrPath = Join-Path $projectRoot 'storage\logs\stripe-listen-error.log'

if (-not (Test-Path -LiteralPath $stripePath)) {
    throw 'Stripe CLI no esta instalado en .tools\stripe\stripe.exe.'
}

$secretLine = Get-Content -LiteralPath $envPath |
    Where-Object { $_ -like 'STRIPE_SECRET=*' } |
    Select-Object -First 1

$stripeSecret = ($secretLine -split '=', 2)[1].Trim()
if (-not $stripeSecret.StartsWith('sk_test_')) {
    throw 'STRIPE_SECRET debe contener una clave de prueba sk_test_.'
}

$env:STRIPE_API_KEY = $stripeSecret

Start-Process `
    -FilePath $stripePath `
    -ArgumentList @(
        'listen',
        '--events',
        'checkout.session.completed,checkout.session.async_payment_succeeded',
        '--forward-to',
        'http://127.0.0.1:8000/stripe/webhook'
    ) `
    -WorkingDirectory $projectRoot `
    -RedirectStandardOutput $stdoutPath `
    -RedirectStandardError $stderrPath `
    -WindowStyle Hidden

Start-Sleep -Seconds 5

$output = (
    (Get-Content -LiteralPath $stdoutPath -Raw -ErrorAction SilentlyContinue) +
    "`n" +
    (Get-Content -LiteralPath $stderrPath -Raw -ErrorAction SilentlyContinue)
)
$webhookSecret = [regex]::Match($output, 'whsec_[A-Za-z0-9]+').Value

if (-not $webhookSecret) {
    throw 'Stripe CLI no devolvio el secreto del webhook. Revisa storage/logs/stripe-listen-error.log.'
}

$envContent = Get-Content -LiteralPath $envPath -Raw
$envContent = [regex]::Replace(
    $envContent,
    '(?m)^STRIPE_WEBHOOK_SECRET=.*$',
    'STRIPE_WEBHOOK_SECRET=' + $webhookSecret
)
Set-Content -LiteralPath $envPath -Value $envContent -Encoding UTF8

& php (Join-Path $projectRoot 'artisan') config:clear
Write-Output 'Stripe webhook activo y configurado.'
