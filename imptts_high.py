import edge_tts
import asyncio

async def main():
    with open("chuthien_huyenlinh.txt", "r", encoding="utf-8") as f:
        ssml_text = f.read()

    # Bạn có thể đổi giọng nếu muốn: vi-VN-HoaiMyNeural (nữ), vi-VN-NamMinhNeural (nam)
    communicate = edge_tts.Communicate(ssml_text, voice="vi-VN-NamMinhNeural")
    await communicate.save("chuthien_huyenlinh.wav")

asyncio.run(main())
