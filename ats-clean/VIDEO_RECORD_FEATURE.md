# Video Record Question Feature

## Overview
Fitur Video Record memungkinkan pembuatan pertanyaan test yang meminta peserta untuk merekam video testimonial atau pesan singkat.

## Features
- **Mobile-friendly UI**: Interface yang responsif untuk perangkat mobile
- **Real-time recording**: Merekam video langsung di browser
- **Video preview**: Dapat melihat ulang video sebelum submit
- **Retake option**: Dapat merekam ulang jika tidak puas
- **Timer display**: Menampilkan durasi recording
- **Auto-scoring**: Video answers otomatis mendapat poin penuh

## Technical Implementation

### Database Changes
1. **test_questions table**: Menambahkan `video_record` ke enum `question_type`
2. **test_answers table**: Menambahkan field `video_answer` untuk menyimpan URL video

### Frontend Components
- Video recording interface dengan 4 tombol kontrol
- Responsive design untuk mobile dan desktop
- Real-time timer dan status display
- Video preview dengan controls

### Backend Logic
- Controller validation untuk `video_answer` field
- Auto-scoring untuk video answers
- Storage menggunakan blob URL (client-side)

## Usage

### Admin Panel
1. Buat test question baru
2. Pilih "Video Record (Testimonial)" sebagai question type
3. Set points dan order
4. Save question

### Frontend Test
1. User mengakses test yang memiliki video record question
2. Klik tombol merah untuk mulai recording
3. Klik tombol stop untuk menghentikan recording
4. Preview video dengan tombol play
5. Retake jika diperlukan
6. Submit answer

## Browser Compatibility
- Chrome/Chromium: Full support
- Firefox: Full support
- Safari: Full support
- Edge: Full support
- Mobile browsers: Full support

## Security Notes
- Video recording memerlukan permission camera/microphone
- Video disimpan sebagai blob URL (temporary)
- Tidak ada video yang diupload ke server (client-side only)

## Future Enhancements
- Server-side video storage
- Video compression
- Multiple video formats support
- Video duration limits
- Video quality settings
