import serial
import requests
import time

# --- Configuration ---
ARDUINO_PORT = "COM4"
BAUD_RATE = 9600
API_BASE = "http://127.0.0.1:8000/api"

# --- Setup Serial ---
ser = serial.Serial(ARDUINO_PORT, BAUD_RATE, timeout=1)
time.sleep(2)  # Wait for Arduino to initialize

print("Python-Arduino bridge started...")

while True:
    try:
        # --- Poll Laravel for user login status ---
        resp = requests.get(f"{API_BASE}/check-login").json()
        if resp.get("logged_in"):
            ser.write(b"USER_LOGGED_IN\n")
        else:
            ser.write(b"NO_USER\n")

        # --- Read Arduino messages ---
        while ser.in_waiting > 0:
            line = ser.readline().decode().strip()
            if not line:
                continue

            print("Arduino sent:", line)

            # Bottle detected
            if line == "BOTTLE_DETECTED":
                r = requests.post(f"{API_BASE}/bottle-inserted").json()
                if r.get("success"):
                    points = r.get("points_per_bottle", 0)
                    total = r.get("points", 0)  # <-- use points returned by API
                    ser.write(f"POINTS:{total}\n".encode())
                    print(f"Bottle counted. Points per bottle: {points}, Total points: {total}")

            # Bottle ignored because no user
            elif line == "NO_USER_BOTTLE_IGNORED":
                print("Bottle ignored: no active user")

            # Points updated feedback from Arduino
            elif line.startswith("POINTS_UPDATED:"):
                points = int(line.split(":")[1])
                print(f"Arduino confirms points updated: {points}")

        time.sleep(1)

    except Exception as e:
        print("Error:", e)
        time.sleep(2)
