#!/usr/bin/env python3
import os
import glob
from PIL import Image, ImageDraw, ImageFont

def create_placeholder_image(filename, text, size=(300, 200), color=(100, 150, 200), text_color=(255, 255, 255)):
    # Create image with specified size
    img = Image.new('RGB', size, color)
    draw = ImageDraw.Draw(img)
    
    # Try to use a default font
    try:
        font = ImageFont.truetype("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", 20)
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
        x = (size[0] - text_width) // 2
        y = (size[1] - text_height) // 2
        draw.text((x, y), text, fill=text_color, font=font)
    else:
        # Fallback: draw text without font
        draw.text((size[0]//2, size[1]//2), text, fill=text_color)
    
    # Save as JPEG
    img.save(filename, 'JPEG', quality=85)
    print(f"Updated {filename}")

def update_all_images():
    base_path = "/home/amalia/laravel-breeze-admin/storage/app/public"
    
    # Update program images
    program_files = glob.glob(f"{base_path}/program/*.jpg")
    for file in program_files:
        if os.path.getsize(file) < 1000:  # Likely a text file
            filename = os.path.basename(file)
            create_placeholder_image(file, f"Program {filename[:10]}")
    
    # Update product images  
    product_files = glob.glob(f"{base_path}/produk/*.jpg")
    for i, file in enumerate(product_files):
        if os.path.getsize(file) < 1000:  # Likely a text file
            filename = os.path.basename(file)
            create_placeholder_image(file, f"Produk {i+1}", size=(160, 160))

if __name__ == "__main__":
    update_all_images()
