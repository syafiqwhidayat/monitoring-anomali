import requests
import json
import time

# Configuration
BASE_URL = "http://localhost:8080"
OLLAMA_URL = "http://localhost:11434/api/generate"
API_KEY = "TokenRahasiaFasihToSidikAnomali2026!"

headers = {
    "Content-Type": "application/json",
    "X-API-KEY": API_KEY
}

def fetch_pending():
    try:
        response = requests.get(f"{BASE_URL}/api/summarize/pending", headers=headers)
        response.raise_for_status()
        return response.json().get('data', [])
    except Exception as e:
        print(f"Error fetching pending: {e}")
        return []

def call_ollama(prompt):
    payload = {
        "model": "gemma4:12b",  # Model yang terpasang di Ollama lokal
        "prompt": prompt,
        "stream": False
    }
    try:
        response = requests.post(OLLAMA_URL, json=payload)
        response.raise_for_status()
        return response.json().get('response', '')
    except Exception as e:
        print(f"Error calling Ollama: {e}")
        return None

def update_summary(summary_id, result_text):
    payload = {
        "id": summary_id,
        "hasil_kesimpulan": result_text
    }
    try:
        response = requests.post(f"{BASE_URL}/api/summarize/update", headers=headers, json=payload)
        response.raise_for_status()
        print(f"Successfully updated ID: {summary_id}")
    except Exception as e:
        print(f"Error updating ID {summary_id}: {e}")

def main():
    print("Starting Ollama summarizer loop...")
    while True:
        pending_data = fetch_pending()
        if not pending_data:
            print("No pending summaries. Sleeping for 60 seconds...")
            time.sleep(60)
            continue

        for item in pending_data:
            id_kategori = item.get('id_kategori_anomali')
            kode_wilayah = item.get('kode_wilayah')
            detil_anomali = item.get('detil_anomali') or item.get('definisi_anomali') or 'Tidak ada detail.'
            kesimpulan_lama = item.get('hasil_kesimpulan')
            teksJawabanBaru = item.get('teksJawabanBaru', '')
            
            print(f"Processing Category ID: {id_kategori} | Wilayah: {kode_wilayah}")

            if kesimpulan_lama:
                prompt = (
                    "Anda adalah AI analis data statistik. Tugas Anda adalah memperbarui kesimpulan kualitatif "
                    "berdasarkan adanya data konfirmasi baru dari petugas lapangan.\n\n"
                    f"Konteks/Detail Masalah Anomali:\n\"{detil_anomali}\"\n\n"
                    f"Berikut adalah Poin Kesimpulan yang Telah Dibuat Sebelumnya:\n{kesimpulan_lama}\n\n"
                    f"Berikut adalah Kumpulan Jawaban Konfirmasi BARU dari petugas yang masuk setelah kesimpulan di atas dibuat:\n{teksJawabanBaru}\n\n"
                    "TUGAS ANDA:\n"
                    "Analisis apakah jawaban baru di atas memuat alasan/pola baru yang belum tercover di kesimpulan lama. "
                    "Gabungkan dan perbarui kesimpulan tersebut menjadi satu kesatuan baru dengan syarat mutlak: TETAP BERUPA POIN-POIN RINGKAS ANTARA 2 SAMPAI MAKSIMAL 5 POIN SAJA. "
                    "Jika ada temuan baru yang penting dari jawaban baru tersebut, masukkan dengan mengeliminasi atau melebur poin lama yang kurang krusial agar jumlahnya tidak lebih dari 5 poin.\n\n"
                    "Ketentuan:\n"
                    "- Gunakan bahasa Indonesia formal dan lugas.\n"
                    "- Langsung ke poin-poin tanpa kalimat pembuka atau penutup."
                )
            else:
                prompt = (
                    "Anda adalah AI analis data statistik. Tugas Anda adalah membuat kesimpulan kualitatif ringkas "
                    "berdasarkan data konfirmasi dari petugas di lapangan.\n\n"
                    f"Konteks/Detail Masalah Anomali:\n\"{detil_anomali}\"\n\n"
                    f"Berikut adalah Kumpulan Jawaban Konfirmasi dari petugas di lapangan:\n{teksJawabanBaru}\n\n"
                    "TUGAS ANDA:\n"
                    "Buatlah kesimpulan kualitatif ringkas berbentuk 2 sampai maksimal 5 poin inti mengenai:\n"
                    "1. Mengapa data terkonfirmasi demikian (alasan mayoritas lapangan).\n"
                    "2. Kondisi riil atau tindakan perbaikan konkret yang dilaporkan.\n"
                    "3. Jika tidak ada teks jawaban baru maka return kesimpulan sebelumnya, jika belum ada kesimpulan sebelumnya, maka isikan (-).\n"
                    "4. Jika jawaban 'sudah ditindak lanjuti' atau 'sudah diperbaiki' atau sejenisnya, itu maksudnya melakukan perbaikan di aplikasi fasih pendataannya.\n\n\n"
                    "Ketentuan:\n"
                    "- Gunakan bahasa Indonesia formal dan lugas.\n"
                    "- Langsung ke poin-poin tanpa kalimat pembuka atau penutup."
                )

            hasil_ai = call_ollama(prompt)
            
            if hasil_ai:
                update_summary(id_kategori, hasil_ai)
            else:
                print(f"Failed to get AI response for ID: {id_kategori}")
            
            time.sleep(3) # Jedah kecil antar item

if __name__ == "__main__":
    main()
