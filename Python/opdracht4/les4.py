class Student:
  def __init__(self, naam, leeftijd):
    self.naam = naam
    self.leeftijd = leeftijd
  def begroet(self):
    print(f"Hallo, ik ben {self.naam}!")

studenten = [
  Student("Ali", 19),
  Student("Sara", 20),
  Student("Jan", 17),
]
for s in studenten:
  s.begroet()

count = 0
for student in studenten:
  if student.leeftijd >= 18:
    count += 1
print(count)

total = 0
for s in studenten:
  total += s.leeftijd
gem = total / len(studenten)
print(gem)