class Student:
  def __init__(self, naam, leeftijd):
    self.naam = naam
    self._leeftijd = leeftijd
  def get_leeftijd(self):
    return self._leeftijd
  def set_leeftijd(self, nieuwe_leeftijd):
    if nieuwe_leeftijd < 0:
      print("Leeftijd mag niet negatief zijn!")
      return
    elif nieuwe_leeftijd > 130:
      print("Leeftijd mag niet boven 130 zijn!")
      return
    self._leeftijd = nieuwe_leeftijd
  def verjaar(self):
    x = self.get_leeftijd() + 1
    self.set_leeftijd(x)


s1 = Student("Ali", 19)
print(s1.get_leeftijd())
s1.set_leeftijd(20)
print(s1.get_leeftijd())
s1.set_leeftijd(-5)

print(f"Ali leeftijd voor verjaardag: {s1.get_leeftijd()}")
s1.verjaar()
print(f"Ali leeftijd na verjaardag: {s1.get_leeftijd()}")