<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Hello World',
                'difficulty' => 'Easy',
                'code' => "#include <stdio.h>\n\nint main() {\n    printf(\"Hello, World!\\n\");\n    return 0;\n}"
            ],
            [
                'title' => 'Check Even or Odd',
                'difficulty' => 'Easy',
                'code' => "#include <stdio.h>\n\nint main() {\n    int num = 7;\n    if (num % 2 == 0)\n        printf(\"Even\\n\");\n    else\n        printf(\"Odd\\n\");\n    return 0;\n}"
            ],
            [
                'title' => 'Find Factorial using Recursion',
                'difficulty' => 'Medium',
                'code' => "#include <stdio.h>\n\nlong int multiplyNumbers(int n) {\n    if (n >= 1)\n        return n * multiplyNumbers(n - 1);\n    else\n        return 1;\n}\n\nint main() {\n    int n = 5;\n    printf(\"Factorial = %ld\\n\", multiplyNumbers(n));\n    return 0;\n}"
            ],
            [
                'title' => 'Fibonacci Series',
                'difficulty' => 'Medium',
                'code' => "#include <stdio.h>\n\nint main() {\n    int i, n = 10, t1 = 0, t2 = 1, nextTerm;\n    for (i = 1; i <= n; ++i) {\n        printf(\"%d, \", t1);\n        nextTerm = t1 + t2;\n        t1 = t2;\n        t2 = nextTerm;\n    }\n    return 0;\n}"
            ],
            [
                'title' => 'Reverse an Array',
                'difficulty' => 'Medium',
                'code' => "#include <stdio.h>\n\nint main() {\n    int arr[] = {1, 2, 3, 4, 5};\n    int n = 5;\n    for (int i = n - 1; i >= 0; i--) {\n        printf(\"%d \", arr[i]);\n    }\n    return 0;\n}"
            ],
            [
                'title' => 'Check Prime Number',
                'difficulty' => 'Medium',
                'code' => "#include <stdio.h>\n\nint main() {\n    int n = 29, isPrime = 1;\n    for (int i = 2; i <= n / 2; ++i) {\n        if (n % i == 0) {\n            isPrime = 0;\n            break;\n        }\n    }\n    if (isPrime)\n        printf(\"Prime\\n\");\n    else\n        printf(\"Not Prime\\n\");\n    return 0;\n}"
            ],
            [
                'title' => 'Pointer Swap',
                'difficulty' => 'Medium',
                'code' => "#include <stdio.h>\n\nvoid swap(int *a, int *b) {\n    int temp = *a;\n    *a = *b;\n    *b = temp;\n}\n\nint main() {\n    int x = 10, y = 20;\n    swap(&x, &y);\n    printf(\"x = %d, y = %d\\n\", x, y);\n    return 0;\n}"
            ],
            [
                'title' => 'Bubble Sort',
                'difficulty' => 'Hard',
                'code' => "#include <stdio.h>\n\nvoid bubbleSort(int arr[], int n) {\n    for (int i = 0; i < n - 1; i++) {\n        for (int j = 0; j < n - i - 1; j++) {\n            if (arr[j] > arr[j + 1]) {\n                int temp = arr[j];\n                arr[j] = arr[j + 1];\n                arr[j + 1] = temp;\n            }\n        }\n    }\n}\n\nint main() {\n    int arr[] = {64, 34, 25, 12, 22};\n    bubbleSort(arr, 5);\n    return 0;\n}"
            ],
            [
                'title' => 'String Length without strlen',
                'difficulty' => 'Easy',
                'code' => "#include <stdio.h>\n\nint main() {\n    char str[] = \"CodeRacer\";\n    int length = 0;\n    while (str[length] != '\\0') {\n        length++;\n    }\n    printf(\"Length: %d\\n\", length);\n    return 0;\n}"
            ],
            [
                'title' => 'Matrix Addition',
                'difficulty' => 'Hard',
                'code' => "#include <stdio.h>\n\nint main() {\n    int a[2][2] = {{1, 2}, {3, 4}};\n    int b[2][2] = {{5, 6}, {7, 8}};\n    int sum[2][2];\n    for (int i = 0; i < 2; i++) {\n        for (int j = 0; j < 2; j++) {\n            sum[i][j] = a[i][j] + b[i][j];\n            printf(\"%d \", sum[i][j]);\n        }\n        printf(\"\\n\");\n    }\n    return 0;\n}"
            ],
        ];

        foreach ($programs as $prog) {
            Program::create($prog);
        }
    }
}