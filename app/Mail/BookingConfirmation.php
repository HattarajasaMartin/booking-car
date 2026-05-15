// app/Mail/BookingConfirmation.php
class BookingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Konfirmasi Booking Mobil #' . $this->booking->id);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.booking.confirmation');
    }
}