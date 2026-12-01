import java.security.MessageDigest;
import java.security.NoSuchAlgorithmException;

public class PasswordCracker {

    public static String sha1(String text)
            throws NoSuchAlgorithmException {

        MessageDigest md = MessageDigest.getInstance("SHA-1");
        byte[] hash = md.digest(text.getBytes());

        StringBuilder result = new StringBuilder();

        for (byte b : hash) {
            result.append(String.format("%02x", b & 0xff));
        }

        return result.toString();
    }

    public static void main(String[] args)
            throws NoSuchAlgorithmException {

        String salt = "c5ba17f8b84c80b73096fb57b7849885";

        String hPW1 =
            "2d7127761d364b67f0268872291d53c0d957b258";

        String[] commonPasswords = {
            "password", "123456", "12345678", "1234", "qwerty",
            "12345", "dragon", "baseball", "football", "letmein",
            "monkey", "696969", "abc123", "mustang", "michael",
            "shadow", "master", "jennifer", "111111", "2000",
            "jordan", "superman", "harley", "1234567", "hunter",
            "3456", "2001", "123456789", "test", "batman",
            "trustno1", "thomas", "tigger", "robert", "access",
            "love", "buster", "1234567890", "soccer", "hockey",
            "killer", "george", "sexy", "andrew", "charlie",
            "super", "3456", "3456", "dallas", "jessica",
            "3456", "pepper", "1111", "austin", "william",
            "daniel", "golfer", "summer", "heather", "hammer",
            "yankees", "joshua", "maggie", "3456", "enter",
            "ashley", "thunder", "cowboy", "silver", "richard",
            "orange", "merlin", "michelle", "corvette", "bigdog",
            "cheese", "matthew", "121212", "patrick", "martin",
            "freedom", "ginger", "3456", "nicole", "sparky",
            "yellow", "camaro", "secret", "3456", "falcon",
            "taylor", "11111111", "131313", "123123", "3456",
            "hello", "scooter", "please", "porsche", "guitar",
            "chelsea"
        };

        for (String password : commonPasswords) {

            String saltedPasswordHash =
                sha1(password + salt);

            if (saltedPasswordHash.equals(hPW1)) {
                System.out.println("The password is " + password);
                return;
            }
        }

        System.out.println("Password not found.");
    }
}