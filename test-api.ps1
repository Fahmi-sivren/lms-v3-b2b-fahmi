# Test API Connection
try {
    $response = Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/branches" -Headers @{"Accept"="application/json"}
    Write-Host "API Response Status: $($response.StatusCode)"
    Write-Host "API Response Content:"
    Write-Host $response.Content
} catch {
    Write-Host "Error: $($_.Exception.Message)"
}
