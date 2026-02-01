#!/usr/bin/env python3
from PIL import Image, ImageDraw, ImageFont
import sys
import os

def create_placeholder_image(filename, text, color=(100, 150, 200), text_color=(255, 255, 255)):
    # Create image with specified size
    img = Image.new('RGB', (800, 420), color)
    draw = ImageDraw.Draw(img)
    
    # Try to use a default font
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 40)
    except:
        try:
            font = ImageFont.load_default()
        except:
            font = None
    
    # Draw text in center
    if font:
        bbox = draw.textbbox((0, 0), text, font=font)
        text_width = bbox[2] - bbox[0]
        text_height = bbox[3] - bbox[1]
        x = (800 - text_width) // 2
        y = (420 - text_height) // 2
        draw.text((x, y), text, fill=text_color, font=font)
    else:
        # Fallback: draw text without font
        draw.text((400, 200), text, fill=text_color)
    
    # Save as JPEG
    img.save(filename, 'JPEG', quality=85)
    print(f"Created {filename}")

if __name__ == "__main__":
    if len(sys.argv) < 3:
        print("Usage: python3 create_placeholder.py <filename> <text>")
        sys.exit(1)
    
    filename = sys.argv[1]
    text = sys.argv[2]
    
    # Create directory if it doesn't exist
    os.makedirs(os.path.dirname(filename), exist_ok=True)
    
    create_placeholder_image(filename, text)
