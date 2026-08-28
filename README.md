# Code Review Bot E2E Test

Repo throwaway untuk menguji AI code-review bot.

Berisi `OrderService.php` dengan beberapa isu keamanan/kualitas yang sengaja
ditanam agar bot dapat mendeteksinya:
- Raw SQL injection (user input concat ke query)
- Hardcoded API key
- Null arithmetic risk
- Magic number & hardcoded URL
