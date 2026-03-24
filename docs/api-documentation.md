# API Documentation

## Base URL
http://localhost/api-gateway-project/

---

## 1. Weather API

Endpoint:
GET /?endpoint=weather

Description:
Get real-time weather data from external API.

Parameters:
- city (string) → Example: Manila

Example Request:
http://localhost/api-gateway-project/?endpoint=weather&city=Manila

Response:
{
  "temperature": 30,
  "weather": "Sunny"
}

---

## 2. Maps API

Endpoint:
GET /?endpoint=maps

Description:
Get location coordinates using Google Maps API.

Parameters:
- location (string) → Example: Cebu

Example Request:
http://localhost/api-gateway-project/?endpoint=maps&location=Cebu

Response:
{
  "lat": 10.3157,
  "lng": 123.8854
}

---

## 3. Email API

Endpoint:
GET /?endpoint=email

Description:
Send email notification.

Example Response:
{
  "message": "Email sent successfully"
}

---

## 4. SMS API

Endpoint:
GET /?endpoint=sms

Description:
Send SMS notification.

Example Response:
{
  "message": "SMS sent successfully"
}

---

## 5. Payment API

Endpoint:
GET /?endpoint=payment

Description:
Process payment transaction.

Example Response:
{
  "status": "Payment successful"
}