import java.util.*;
abstract class Shape
{
    double r,h,w,area;
    abstract void Area();
}
class Circle extends Shape{
    Circle(float r,float a){
        this.r = r;
    }
    void Area()
    {
        area = 3.14*r*r;
        System.out.println("Area Of Circle :");
    }
}
class Ractangle extends Shape
{
    Rectangle(float h,float w,float a)
    {
        this.h = h;
        this.w = w;

    }
    void Area()
    {
        area = h*w;
    }
}
public class area {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        float r,h,w;
        System.out.println("Enter radii :");
        r = sc.nextFloat();
        System.out.println("Enter length :");
        h = sc.nextFloat();
        System.out.println("Enter width :");
        w = sc.nextFloat();
    }
    
}
