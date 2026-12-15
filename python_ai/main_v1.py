"""Versi uji: jalankan loop summarizer, tetapi hasil Ollama hanya dicetak."""

import main


def lihat_hasil(summary_id, result_text):
    print(f"--- Hasil Ollama untuk ID {summary_id} (tidak di-push) ---\n{result_text}\n")


# Timpa fungsi push agar hasil tidak dikirim ke API.
main.update_summary = lihat_hasil

if __name__ == "__main__":
    main.main()
