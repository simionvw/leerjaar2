class Student:
    def __init__(self, naam, leeftijd, opleiding):
        self.naam = naam
        self.leeftijd = leeftijd
        self.opleiding = opleiding

    def begroet(self):
        print(f"Hallo, ik ben {self.naam} en ik ben {self.leeftijd} jaar en ik studeer {self.opleiding}.")

student1 = Student("Ali", 19, "sociologie")
student1.begroet()

student2 = Student("sara", 20, "software development")
student2.begroet()  

