from PIL import Image, ImageDraw, ImageFont
import os

# Output directory
output_dir = "test_images"
os.makedirs(output_dir, exist_ok=True)

# Image size and background
width, height = 400, 400
bg_color = (41, 41, 41)  # Dark gray
text_color = (255, 255, 255)

# Load font
try:
    font = ImageFont.truetype("arial.ttf", size=48)
except IOError:
    font = ImageFont.load_default()

for i in range(1, 21):
    # Create image
    img = Image.new("RGB", (width, height), color=bg_color)
    draw = ImageDraw.Draw(img)

    text = f"Test {i:02d}"

    # Use textbbox instead of textsize
    bbox = draw.textbbox((0, 0), text, font=font)
    text_width = bbox[2] - bbox[0]
    text_height = bbox[3] - bbox[1]
    x = (width - text_width) / 2
    y = (height - text_height) / 2

    # Draw text
    draw.text((x, y), text, fill=text_color, font=font)

    # Save image
    filename = f"{output_dir}/{i:02d}.png"
    img.save(filename)

print("✅ Images created successfully.")
