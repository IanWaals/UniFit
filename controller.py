
import asyncio
import signal
import socket
import threading

from bleak import BleakClient, BleakScanner
from evdev import UInput, ecodes


# ==========================================
# BLE CONFIGURATION
# ==========================================

BLE_NAME = "Uni-BT-NFC"

UUID_SERVICE = "4fafc201-1fb5-459e-8fcc-c5c9c331914b"
UUID_JOYSTICK = "beb5483e-36e1-4688-b7f5-ea07361b26a8"
UUID_NFC = "beb5483e-36e1-4688-b7f5-ea07361b26a9"
UUID_ANSWER = "beb5483e-36e1-4688-b7f5-ea07361b26aa"


# ==========================================
# TCP CONFIGURATION
# ==========================================

GODOT_IP = "127.0.0.1"
GODOT_PORT = 5005

tcp_socket = None
tcp_lock = threading.Lock()


def connect_to_godot():
	global tcp_socket

	with tcp_lock:
		try:
			if tcp_socket is not None:
				tcp_socket.close()

			new_socket = socket.socket(
				socket.AF_INET,
				socket.SOCK_STREAM
			)

			new_socket.setsockopt(
				socket.SOL_SOCKET,
				socket.SO_KEEPALIVE,
				1
			)

			new_socket.connect((GODOT_IP, GODOT_PORT))

			tcp_socket = new_socket

			print("[TCP] Connected to Godot!")
			return True

		except Exception as error:
			print(f"[TCP] Connection failed: {error}")

			if tcp_socket is not None:
				tcp_socket.close()

			tcp_socket = None
			return False


def send_to_godot(message):
	global tcp_socket

	with tcp_lock:
		if tcp_socket is None:
			print("[TCP] Not connected. Reconnecting...")

			try:
				new_socket = socket.socket(
					socket.AF_INET,
					socket.SOCK_STREAM
				)

				new_socket.connect((GODOT_IP, GODOT_PORT))
				tcp_socket = new_socket

				print("[TCP] Reconnected to Godot!")

			except Exception as error:
				print(f"[TCP] Reconnection failed: {error}")
				tcp_socket = None
				return False

		try:
			tcp_socket.sendall(
				(message + "\n").encode("utf-8")
			)

			print(f"[TCP] Sent: {message}")
			return True

		except Exception as error:
			print(f"[TCP] Send error: {error}")

			tcp_socket.close()
			tcp_socket = None
			return False


def close_tcp_connection():
	global tcp_socket

	with tcp_lock:
		if tcp_socket is not None:
			tcp_socket.close()
			tcp_socket = None

	print("[TCP] Connection closed.")


# ==========================================
# TCP RECEIVE
# ==========================================

def receive_from_godot(client, loop):
	buffer = b""

	while True:
		try:
			data = client.recv(1024)

			if not data:
				print("[TCP] Godot disconnected.")
				break

			buffer += data

			while b"\n" in buffer:
				message, buffer = buffer.split(b"\n", 1)

				message = message.decode("utf-8").strip()

				if message:
					print(f"[TCP] Received from Godot: {message}")

					if message in ("K", "U"):
						asyncio.run_coroutine_threadsafe(
							send_answer_to_esp32(message),
							loop
						)

		except Exception as error:
			print(f"[TCP] Receive error: {error}")
			break


async def send_answer_to_esp32(answer):
	global ble_client

	if ble_client is None or not ble_client.is_connected:
		print("[BLE] Cannot send answer: ESP32 disconnected.")
		return

	try:
		await ble_client.write_gatt_char(
			UUID_ANSWER,
			answer.encode("utf-8"),
			response=True
		)

		print(f"[BLE] Answer sent to ESP32: {answer}")

	except Exception as error:
		print(f"[BLE] Answer error: {error}")


def start_tcp_receiver(loop):
	global tcp_socket

	if tcp_socket is None:
		return

	client = tcp_socket

	thread = threading.Thread(
		target=receive_from_godot,
		args=(client, loop),
		daemon=True
	)

	thread.start()


# ==========================================
# JOYSTICK CONFIGURATION
# ==========================================

DEADZONE = 25
NEUTRAL_COMMAND = None


# ==========================================
# VIRTUAL KEYBOARD
# ==========================================

key_map = {
	"w": ecodes.KEY_W,
	"a": ecodes.KEY_A,
	"s": ecodes.KEY_S,
	"d": ecodes.KEY_D,
	"space": ecodes.KEY_SPACE
}

keyboard = UInput(
	{ecodes.EV_KEY: list(key_map.values())},
	name="UniFit Virtual Keyboard"
)

current_key = None
current_button = 0


def release_all():
	global current_key, current_button

	for key_code in key_map.values():
		keyboard.write(ecodes.EV_KEY, key_code, 0)

	keyboard.syn()

	current_key = None
	current_button = 0


def joystick_to_wasd(x, y):
	if abs(x) <= DEADZONE and abs(y) <= DEADZONE:
		return NEUTRAL_COMMAND

	if abs(x) > abs(y):
		return "a" if x < 0 else "d"

	return "w" if y < 0 else "s"


def handle_joystick(x, y):
	global current_key

	new_key = joystick_to_wasd(x, y)

	if new_key == current_key:
		return

	if current_key is not None:
		keyboard.write(
			ecodes.EV_KEY,
			key_map[current_key],
			0
		)

		print(f"[KEY] Released {current_key.upper()}")

	current_key = new_key

	if current_key is not None:
		keyboard.write(
			ecodes.EV_KEY,
			key_map[current_key],
			1
		)

		print(f"[KEY] Pressed {current_key.upper()}")

	keyboard.syn()


def handle_button(button):
	global current_button

	if button == current_button:
		return

	current_button = button

	if button == 1:
		keyboard.write(
			ecodes.EV_KEY,
			ecodes.KEY_SPACE,
			1
		)

		print("[KEY] Pressed SPACE")

	else:
		keyboard.write(
			ecodes.EV_KEY,
			ecodes.KEY_SPACE,
			0
		)

		print("[KEY] Released SPACE")

	keyboard.syn()


# ==========================================
# BLE CLIENT
# ==========================================

ble_client = None


# ==========================================
# BLE CALLBACKS
# ==========================================

def joystick_notification(sender, data):
	if len(data) != 3:
		return

	x = data[0] if data[0] < 128 else data[0] - 256
	y = data[1] if data[1] < 128 else data[1] - 256

	button = data[2]

	print(f"[JOY] X={x}, Y={y}, Button={button}")

	handle_joystick(x, y)
	handle_button(button)


def nfc_notification(sender, data):
	try:
		uid = data.decode("utf-8").strip()

		if not uid:
			return

		print(f"[NFC] Received UID: {uid}")

		send_to_godot(uid)

	except Exception as error:
		print(f"[NFC] Error: {error}")


# ==========================================
# BLE CONNECTION
# ==========================================

async def run_controller():
	global ble_client

	while True:
		try:
			print(f"[BLE] Searching for {BLE_NAME}...")

			device = await BleakScanner.find_device_by_name(
				BLE_NAME,
				timeout=10.0
			)

			if device is None:
				print("[BLE] Controller not found.")
				await asyncio.sleep(3)
				continue

			print(f"[BLE] Found {device.address}")

			async with BleakClient(device) as client:
				ble_client = client

				print("[BLE] Connected!")

				await client.start_notify(
					UUID_JOYSTICK,
					joystick_notification
				)

				await client.start_notify(
					UUID_NFC,
					nfc_notification
				)

				print("[SYSTEM] Controller ready.")

				while client.is_connected:
					await asyncio.sleep(0.5)

		except asyncio.CancelledError:
			raise

		except Exception as error:
			print(f"[ERROR] {error}")

		finally:
			ble_client = None
			release_all()

			print("[BLE] Disconnected. All keys released.")

		await asyncio.sleep(3)


# ==========================================
# MAIN
# ==========================================

async def main():
	loop = asyncio.get_running_loop()
	stop_event = asyncio.Event()

	for sig in (signal.SIGINT, signal.SIGTERM):
		loop.add_signal_handler(sig, stop_event.set)

	# Connect to Godot
	while not connect_to_godot():
		await asyncio.sleep(2)

	# TCP TEST MESSAGE
	send_to_godot("TEST_UID_123456")

	# Start TCP receiver
	start_tcp_receiver(loop)

	# Start Bluetooth controller
	controller_task = asyncio.create_task(run_controller())

	try:
		await stop_event.wait()

	finally:
		controller_task.cancel()

		try:
			await controller_task
		except asyncio.CancelledError:
			pass

		release_all()
		close_tcp_connection()

		print("[SYSTEM] Controller stopped.")


# ==========================================
# START
# ==========================================

if __name__ == "__main__":
	try:
		asyncio.run(main())

	finally:
		release_all()
		keyboard.close()
