<template>
  <h1 class="">Where AS Method</h1>
  <p>The <code>where_as</code> method is part of database class builder for filtering data compatible with WHERE Clause on SQL. This method support chained, and has flow from top to bottom while bracket are used. The <b>difference</b> is this method does not automatically escaped</p>

  <CodeSnippet src="3.2/model/where_as/1" />
  <h2>Parameters</h2>
  <p>Where method has 2 required parameters that is <b>column name</b> and <b>value</b>, another parameters are optional. Here is the completed parameters can be used by where methods</p>
  <CodeSnippet src="3.2/model/where_as/2" />
  <h3>COLUMN_NAME</h3>
  <p>Column name required for filtering data from table. The columname should exist on selected table. This method has unescaped value.</p>
  <h3>VALUE</h3>
  <p>Value required for matched with data on table. This method has unescaped value.</p>
  <h3>Combining Method</h3>
  <p>Default value is AND, this parameter useful for filtering data for multiple condition. Available value <b>AND</b> or <b>OR</b>. Value of this parameter is not case sensitive.</p>
  <h3>Relational Operator</h3>
  <p>Value required for matched COLUMN_NAME with value. Available value:</p>
  <ul>
    <li>=</li>
    <li>&lt;</li>
    <li>&gt;</li>
    <li>&lt;=</li>
    <li>&gt;=</li>
    <li>&lt;&gt;</li>
    <li>like</li>
    <li>like%</li>
    <li>%like</li>
    <li>%like%</li>
    <li>notlike</li>
    <li>notlike%</li>
    <li>%notlike</li>
    <li>%notlike%</li>
  </ul>
  <p>Value of this parameter is not case sensitive.</p>
  <h3>OPEN BRACKET</h3>
  <p>Required for adding bracket for prioritize condition filtering, default value 0. Available value <b>1</b> and <b>0</b>.</p>
  <h3>CLOSE BRACKET</h3>
  <p>Required for adding bracket for prioritize condition filtering, default value 0. Available value <b>1</b> and <b>0</b>.</p>
  <h2>Escaping Value</h2>
  <p>Escaping value is required for string matching. Here is the example</p>
  <CodeSnippet src="3.2/model/where_as/3" />
  <h2>Basic Where Condition</h2>
  <p>For basic usage, Seme Framework has basic where method called <DocLink to="/3.2/model/where/">where method</DocLink>.</p>
</template>

<script>
export const meta = {
  title: 'Where AS method',
  description: 'Learn where_as method from $db property on SENE_Model class for Seme Framework version 3.2.x'
}
</script>
